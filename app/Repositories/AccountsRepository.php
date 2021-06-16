<?php

namespace App\Repositories;



use App\DoneAppTransaction;
use App\DoneAppWallet;
use App\PartnerBalanceTranHistory;
use App\PartnerBankAccount;
use App\PartnerMaturedLock;
use App\PartnerWithdrawalHistories;
use App\Repositories\Interfaces\AccountsRepositoryInterface;
use App\ServicePartner;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;


class AccountsRepository implements AccountsRepositoryInterface
{
    public function getWithdrawalRequestCount(){

        $withdrawal['today_request'] = PartnerWithdrawalHistories::whereDate('withdrawal_tran_date',date('Y-m-d'))->where('withdrawal_tran_status','requested')->count();
        $withdrawal['today_in_transit'] = PartnerWithdrawalHistories::whereDate('withdrawal_tran_date',date('Y-m-d'))->where('withdrawal_tran_status','in_transit')->count();
        $withdrawal['today_paid'] = PartnerWithdrawalHistories::whereDate('withdrawal_tran_date',date('Y-m-d'))->where('withdrawal_tran_status','paid')->count();

        $withdrawal['total_request'] = PartnerWithdrawalHistories::where('withdrawal_tran_status','requested')->count();
        $withdrawal['total_in_transit'] = PartnerWithdrawalHistories::where('withdrawal_tran_status','in_transit')->count();
        $withdrawal['total_paid'] = PartnerWithdrawalHistories::where('withdrawal_tran_status','paid')->count();

        return $withdrawal;
    }

    public function getWithdrawalTranListByType($type,$limit=10){

        $withdrawal_tran['withdrawal_tran_list'] = PartnerWithdrawalHistories::where('withdrawal_tran_status',$type)
            ->leftJoin('service_partner_info','partner_withdrawal_histories.withdrawal_tran_partner_id','=','service_partner_info.id')

            ->leftJoin('partner_bank_accounts', function ($join) {
                $join->on('partner_withdrawal_histories.withdrawal_tran_partner_id', '=', 'partner_bank_accounts.bank_account_partner_id');
                $join->on('partner_withdrawal_histories.withdrawal_bank_id', '=', 'partner_bank_accounts.id')
                      ->where('partner_withdrawal_histories.withdrawal_bank_id', '!=', 0);
            })
            ->select('partner_withdrawal_histories.*','service_partner_info.*','partner_bank_accounts.*','partner_withdrawal_histories.id as withdrawal_tran_id')
            ->orderBy('withdrawal_tran_date','desc')->paginate($limit);
        $withdrawal_tran['withdrawal_tran_list']->setPath(URL::current());
        $withdrawal_tran['withdrawal_tran_list_pagination']=$withdrawal_tran['withdrawal_tran_list']->appends(['tab'=>$type])->render();
        $withdrawal_tran['withdrawal_tran_list_perPage']=$withdrawal_tran['withdrawal_tran_list']->perPage();

        return $withdrawal_tran;
    }

    public function getWithdrawalTranListDetails($tran_id){

        $withdrawal_tran_details = PartnerWithdrawalHistories::where('partner_withdrawal_histories.id',$tran_id)
            ->leftJoin('service_partner_info','partner_withdrawal_histories.withdrawal_tran_partner_id','=','service_partner_info.id')
            ->leftJoin('partner_bank_accounts', function ($join) {
                $join->on('partner_withdrawal_histories.withdrawal_tran_partner_id', '=', 'partner_bank_accounts.bank_account_partner_id');
                $join->on('partner_withdrawal_histories.withdrawal_bank_id', '=', 'partner_bank_accounts.id')
                    ->where('partner_withdrawal_histories.withdrawal_bank_id', '!=', 0);
            })
            ->select('partner_withdrawal_histories.*','service_partner_info.*','partner_bank_accounts.*','partner_withdrawal_histories.id as withdrawal_tran_id')
            ->first();

        return $withdrawal_tran_details;
    }

    public function getWithdrawalTranListStatusUpdate($tran_id,$status){

        $withdrawal_tran_update = PartnerWithdrawalHistories::where('partner_withdrawal_histories.id',$tran_id)->update(['withdrawal_tran_status'=>$status]);
        return $withdrawal_tran_update;
    }

    public function getWalletBalanceInfo($date){

        $rawStatement ="SELECT date(done_tran_date) as TodayDate,
       SUM(CASE WHEN done_transaction_type = 'order' THEN done_tran_amount ELSE 0 END) TodaysOrders,
       SUM(CASE WHEN done_transaction_type = 'commission' THEN done_tran_amount ELSE 0 END) TodaysCommission,
       SUM(CASE WHEN done_transaction_type = 'deal_promotion' THEN done_tran_amount ELSE 0 END) TodaysDealPromotion,
       SUM(CASE WHEN done_transaction_type = 'locked' THEN done_tran_amount ELSE 0 END) TodaysLocked,
       SUM(CASE WHEN done_transaction_type = 'available' THEN done_tran_amount ELSE 0 END) TodaysAvailable
  FROM done_app_transactions
 WHERE date(done_tran_date)='$date'";

        $walletInfo =DB::select($rawStatement);

        return $walletInfo;
    }

    public function getAppWalletTranListByType($type,$limit=10){

        $app_tran['app_tran_list'] = DoneAppTransaction::where('done_app_transactions.done_transaction_type',$type)
            ->leftJoin('service_partner_info','done_app_transactions.done_tran_partner_id','=','service_partner_info.id')
            ->select('done_app_transactions.*','service_partner_info.*','done_app_transactions.id as app_tran_id')
            ->orderBy('done_app_transactions.done_tran_date','desc')->paginate($limit);
        $app_tran['app_tran_list']->setPath(URL::current());
        $app_tran['app_tran_list_pagination']=$app_tran['app_tran_list']->appends(['tab'=>$type])->render();
        $app_tran['app_tran_list_perPage']=$app_tran['app_tran_list']->perPage();

        return $app_tran;
    }


}
