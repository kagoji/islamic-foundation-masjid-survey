<div class="table-responsive">
    @if(!isset($withdrawal_tran_details->withdrawal_tran_id))
    <div class="alert alert-danger">
        In valid Transaction
    </div>
    @else
    <table class="table table-condensed table-bordered table-striped table-hover">
        <thead>
        <tr>
            <th colspan="2">Tasker Information</th>
        </tr>
        </thead>
        <tbody>

        <tr>
            <td>Name</td>
            <td>{{isset($withdrawal_tran_details->partner_name)?$withdrawal_tran_details->partner_name:''}}</td>
        </tr>
        <tr>
            <td>Mobile</td>
            <td>{{isset($withdrawal_tran_details->partner_mobile_number)?$withdrawal_tran_details->partner_mobile_number:''}}</td>
        </tr>
        <tr>
            <td>Bussiness Type</td>
            <td>{{isset($withdrawal_tran_details->partner_business_type)?strtoupper($withdrawal_tran_details->partner_business_type):''}}</td>
        </tr>

        <tr>
            <td>Address</td>
            <td>{{isset($withdrawal_tran_details->partner_address)?$withdrawal_tran_details->partner_address:''}}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td><span class="label label-info btn-squared">{{isset($withdrawal_tran_details->partner_status)?strtoupper($withdrawal_tran_details->partner_status):''}}</span></td>
        </tr>

        </tbody>
    </table>
    <hr>
    <table class="table table-condensed table-bordered table-striped table-hover">
        <thead>
        <tr>
            <th colspan="2">Bank Information</th>
        </tr>
        </thead>
        <tbody>

        <tr>
            <td>Bank Name</td>
            <td>{{isset($withdrawal_tran_details->bank_name)?$withdrawal_tran_details->bank_name:''}}</td>
        </tr>
        <tr>
            <td>Account Name</td>
            <td>{{isset($withdrawal_tran_details->bank_account_first_name)?$withdrawal_tran_details->bank_account_first_name.' '.$withdrawal_tran_details->bank_account_sur_name:''}}</td>
        </tr>
        <tr>
            <td>Account Number</td>
            <td>{{isset($withdrawal_tran_details->bank_account_number)?$withdrawal_tran_details->bank_account_number:''}}</td>
        </tr>

        <tr>
            <td>Bank Address</td>
            <td>{{isset($withdrawal_tran_details->bank_account_address)?$withdrawal_tran_details->bank_account_address:''}}</td>
        </tr>

        </tbody>
    </table>
    <hr>
    <table class="table table-condensed table-bordered table-striped table-hover">
        <thead>
        <tr>
            <th colspan="2">Withdrawal Information</th>
        </tr>
        </thead>
        <tbody>

            <tr>
                <td>Date</td>
                <td>{{isset($withdrawal_tran_details->withdrawal_tran_date)?$withdrawal_tran_details->withdrawal_tran_date:''}}</td>
            </tr>
            <tr>
                <td>Description</td>
                <td>{{isset($withdrawal_tran_details->withdrawal_tran_desc)?$withdrawal_tran_details->withdrawal_tran_desc:''}}</td>
            </tr>
            <tr>
                <td>Amount</td>
                <td><span class="label label-success btn-squared"><b>{{ $withdrawal_tran_details->withdrawal_tran_currency }}</b> {{ $withdrawal_tran_details->withdrawal_tran_amount }}</span></td>
            </tr>

            <tr>
                <td>Amount</td>
                <td><span class="label label-purple btn-squared">{{ strtoupper($withdrawal_tran_details->withdrawal_tran_status) }}</span></td>
            </tr>

        </tbody>
    </table>
    @endif
</div>

