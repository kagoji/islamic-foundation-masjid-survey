<?php

namespace App\Repositories\Interfaces;


interface AccountsRepositoryInterface
{
    public function getWithdrawalRequestCount();
    public function getWithdrawalTranListByType($type,$limit=10);
    public function getWithdrawalTranListDetails($tran_id);
    public function getWithdrawalTranListStatusUpdate($tran_id,$status);
    public function getWalletBalanceInfo($date);
    public function getAppWalletTranListByType($type,$limit=10);
}
