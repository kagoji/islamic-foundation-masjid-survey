<?php

namespace App\Repositories\Interfaces;


interface WalletRepositoryInterface
{
    public function getPartnerWalletDetailsByPartnerID($partner_id);
    public function getPartnerWalletTranListByWallet($partner_id,$wallet_type,$limit);
    public function getPartnerWalletDetailsByTranID($partnerData,$tran_id,$wallet_type);
    public function getPartnerWalletWithdrawalTransactions($partner_id,$limit);
    public function getPartnerWalletWithdrawalTranDetailsByID($partnerData,$tran_id);
    public function getPartnerWalletWithdrawalInformationByPartnerID($partner_id);

}
