<?php

namespace App\Repositories;



use App\PartnerBalanceTranHistory;
use App\PartnerBankAccount;
use App\PartnerMaturedLock;
use App\PartnerWithdrawalHistories;
use App\Repositories\Interfaces\WalletRepositoryInterface;
use App\ServicePartner;
use Illuminate\Support\Facades\DB;


class WalletRepository implements WalletRepositoryInterface
{
    public function getPartnerWalletDetailsByPartnerID($partner_id){

        $partnerData = ServicePartner::where('service_partner_info.id',$partner_id)
            ->leftJoin('partner_wallets', 'service_partner_info.id', '=', 'partner_wallets.wallet_partner_id')
            ->select('service_partner_info.*','partner_wallets.*')
            ->first();

        $partner['id'] = $partner_id;
        $partner['type'] = 'wallet';
        $partner["attributes"] = [
            "user_id" => strval($partnerData->partner_user_id),
            "name" => $partnerData->partner_name,
            "email" => $partnerData->partner_email,
            "address" => $partnerData->partner_address,
            "type" => $partnerData->partner_business_type,
            "pending_wallet" => isset($partnerData->net_order_wallet_amount)? number_format((float)$partnerData->net_order_wallet_amount, 2, '.', ''):0,
            "available_soon_wallet" => isset($partnerData->net_current_wallet_amount)?number_format((float) $partnerData->net_current_wallet_amount,2,'.',''):0,
            "available_wallet" => isset($partnerData->net_available_wallet_amount)?number_format((float)$partnerData->net_available_wallet_amount,2,'.',''):0,
        ];

        return $partner;
    }

    public function getPartnerWalletTranListByWallet($partner_id,$wallet_type,$limit){

       /* $rawStatment_day_wise_list = "SELECT a.*,date(a.balance_tran_date) as tran_date, sum(a.balance_tran_amount) as total_tran_amount
	FROM partner_balance_tran_histories a
	JOIN (SELECT balance_tran_order_id, COUNT(balance_tran_order_id) as max_count
	FROM partner_balance_tran_histories 
	WHERE balance_transaction_type ='$wallet_type' and balance_tran_partner_id ='$partner_id'
	GROUP BY balance_tran_order_id
	HAVING max_count=1 ) b
	ON a.balance_tran_order_id = b.balance_tran_order_id
	WHERE a.balance_transaction_type ='$wallet_type' and a.balance_tran_partner_id ='$partner_id' and a.balance_transaction_account_type='credit'
	group by tran_date ORDER by tran_date DESC";*/

        $rawStatment_all_list = "SELECT a.*,date(a.balance_tran_date) as tran_date
	FROM partner_balance_tran_histories a
	JOIN (SELECT balance_tran_order_id, COUNT(balance_tran_order_id) as max_count
	FROM partner_balance_tran_histories 
	WHERE balance_transaction_type ='$wallet_type' and balance_tran_partner_id ='$partner_id'
	GROUP BY balance_tran_order_id
	HAVING max_count=1 ) b
	ON a.balance_tran_order_id = b.balance_tran_order_id
	WHERE a.balance_transaction_type ='$wallet_type' and a.balance_tran_partner_id ='$partner_id' and a.balance_transaction_account_type='credit'
	ORDER by tran_date DESC";

        $transactionList = DB::select($rawStatment_all_list);

        $all_tran_data =[];

        if(count($transactionList)>0){
            foreach ($transactionList as $key => $tranData){
                $data = array();
                $data['tran_id'] = $tranData->id;
                $data['tran_date'] = $tranData->tran_date;
                $data['tran_order_id'] = $tranData->balance_tran_order_id	;
                $data['tran_desc'] = $tranData->balance_tran_order_service_name	;
                $data['tran_type'] = $tranData->balance_transaction_account_type;
                $data['tran_currency'] = $tranData->balance_tran_currency;
                $data['tran_amount'] = number_format((float)$tranData->balance_tran_amount,2,'.','');
                $all_tran_data[]=$data;
            }
        }


        return $all_tran_data;
    }

    public function getPartnerWalletDetailsByTranID($partnerData,$tran_id,$wallet_type){


        #Walletname
        $wallet_name='';
        if($wallet_type =='available_soon'){
            $wallet_name = 'current_wallet';
        }elseif ($wallet_type=='pending'){
            $wallet_name = 'order_wallet';
        }elseif ($wallet_type=='available'){
            $wallet_name = 'available_wallet';
        }else{
            return $partner['error']['message'] = "Invalid wallet Type";
        }

        $tran_details = PartnerBalanceTranHistory::where('id',$tran_id)->where(function ($query) use($wallet_name,$partnerData){
            $query->where('balance_tran_partner_id',$partnerData->id);
            $query->where('balance_transaction_type',$wallet_name);
        })->first();

        if(!isset($tran_details->id))
            return $partner['error']['message'] = "Invalid Tran ID";


        $commission_details = PartnerBalanceTranHistory::getOrderPartnerCommission($tran_details);

        $partner['id'] = $tran_id;
        $partner['type'] = 'wallet_transaction';
        $partner["attributes"] = [
            "user_id" => strval($partnerData->partner_user_id),
            "name" => $partnerData->partner_name,
            "email" => $partnerData->partner_email,
            "tran_date" => date('Y-m-d',strtotime($tran_details->balance_tran_date)),
            "tran_order_id" => strval($tran_details->balance_tran_order_id),
            "tran_currency" => $tran_details->balance_tran_currency,
            "tran_amount" => number_format((float)$tran_details->balance_tran_amount,2,'.',''),
            "done_commission" => number_format((float)$commission_details['done_commission_amount'],2,'.',''),
            "commission_rate" => number_format((float)$commission_details['commission_rate'],2,'.',''),
            "net_earned" => ($wallet_type=='pending')? number_format((float)$commission_details['partner_amount'],2,'.',''):number_format((float)$tran_details->balance_tran_amount,2,'.',''),
        ];

        #TransactionStatus
        if($wallet_type=='available_soon'){
            $remaining_days = PartnerMaturedLock::getMaturedRemainingDate($tran_details->balance_tran_order_id);
            $partner["attributes"]['status']='Available in '.$remaining_days. ' days';
        }else{
            $partner["attributes"]['status'] = $wallet_type;
        }

        return $partner;

    }


    public function getPartnerWalletWithdrawalTransactions($partner_id,$limit){

        $partnerData = ServicePartner::where('service_partner_info.id',$partner_id)
            ->leftJoin('partner_wallets', 'service_partner_info.id', '=', 'partner_wallets.wallet_partner_id')
            ->select('service_partner_info.*','partner_wallets.*')
            ->first();

        $partner['id'] = $partner_id;
        $partner['type'] = 'wallet_withdrawal';
        $partner["attributes"] = [
            "user_id" => strval($partnerData->partner_user_id),
            "name" => $partnerData->partner_name,
            "email" => $partnerData->partner_email,
            "available_wallet" => isset($partnerData->net_available_wallet_amount)?number_format((float)$partnerData->net_available_wallet_amount,2,'.',''):0,
        ];

        $partner_withdrawal_list = PartnerWithdrawalHistories::where('withdrawal_tran_partner_id',$partner_id)->orderBy('created_at','desc')->take($limit)->get();

        if(count($partner_withdrawal_list)>0){
            foreach ($partner_withdrawal_list as $key => $tranData){
                $data = array();

                $data['withdrawal_tran_id'] = $tranData->id;
                $data['withdrawal_tran_date'] = date('Y-m-d',strtotime($tranData->withdrawal_tran_date));
                $data['withdrawal_tran_desc'] = $tranData->withdrawal_tran_desc;
                $data['withdrawal_tran_method'] = $tranData->withdrawal_method;
                $data['withdrawal_tran_currency'] = $tranData->withdrawal_tran_currency;
                $data['withdrawal_tran_amount'] = number_format((float)$tranData->withdrawal_tran_amount,2,'.','');

                if($tranData->withdrawal_tran_status=='paid'){
                    $data['withdrawal_tran_status'] ='Paid Out';
                    $partner['included']['transaction']['paid_out'][]= $data;
                }else{
                    $data['withdrawal_tran_status'] ='In transit';
                    $partner['included']['transaction']['in_transit'][]= $data;
                }

                $all_tran_data[]=$data;
            }
        }

        return $partner;

    }


    public function getPartnerWalletWithdrawalTranDetailsByID($partnerData,$tran_id){

        $tran_details = PartnerWithdrawalHistories::where('id',$tran_id)->where(function ($query) use($partnerData){
            $query->where('withdrawal_tran_partner_id',$partnerData->id);
        })->first();

        if(!isset($tran_details->id))
            return $partner['error']['message'] = "Invalid Withdrawal Tran ID";

        $partner['id'] = $tran_id;
        $partner['type'] = 'wallet_withdrawal';
        $partner["attributes"] = [
            "user_id" => strval($partnerData->partner_user_id),
            "name" => $partnerData->partner_name,
            "email" => $partnerData->partner_email,
            "withdrawal_tran_date" => date('Y-m-d',strtotime($tran_details->withdrawal_tran_date)),
            "withdrawal_tran_method" => $tran_details->withdrawal_method,
            "withdrawal_tran_currency" => $tran_details->withdrawal_tran_currency,
            "withdrawal_tran_amount" => number_format((float)$tran_details->withdrawal_tran_amount,2,'.',''),
            "withdrawal_tran_status" => isset($tran_details->withdrawal_tran_status)&& ($tran_details->withdrawal_tran_status=='paid')?'Paid out':'In transit',

        ];

        return $partner;

    }

    public function getPartnerWalletWithdrawalInformationByPartnerID($partner_id){


        $all_bank_details = PartnerBankAccount::where('bank_account_partner_id',$partner_id)->get();

        $all_bank_data= array();

        if(count($all_bank_details)>0){
            foreach ($all_bank_details as $key => $bankData){
                $data = array();

                $data['bank_account_id'] = $bankData->id;
                $data['bank_name'] = $bankData->bank_name;
                $data['bank_account_first_name'] = $bankData->bank_account_first_name;
                $data['bank_account_sur_name'] = $bankData->bank_account_sur_name;
                //$data['bank_account_number'] = substr_replace($bankData->bank_account_number,"xxxxxx",2,8);
                $data['bank_account_number'] = $bankData->bank_account_number;

                $all_bank_data[]=$data;
            }
        }

        return $all_bank_data;

    }



}
