<style>
    .invoice-title h2, .invoice-title h3 {
        display: inline-block;
    }

    .modal{
        width: 1120px !important;
        alignment: center !important;
    }

    .orderDtlPreviewTable > tbody > tr > .no-line {
        border-top: none;
    }

    .orderDtlPreviewTable > thead > tr > .no-line {
        border-bottom: none;
    }

    .orderDtlPreviewTable > tbody > tr > .thick-line {
        border-top: 2px solid;
    }
    .bg-parent {
        font-size: 16px;
        background-color:#636160;
        color:#FFFFFF !important;

    }
    .bg-child {
        font-size: 16px;
        background-color:#C6C6C6;
        color:#4F4F4F;

    }
    .border-style {
        border-top:none !important;
    }
</style>


<div class="modal-header p-2">
    <button type="button" class="close btn-warning" data-dismiss="modal" aria-hidden="true">
        <i class="clip-close-3"></i>
    </button>
    <h4 class="modal-title text-info">Order Details preview</h4>
</div>
<div class="modal-body">
    <div class="container">
        <div class="row">
            <div class="col-xs-12">
                <div class="invoice-title">
                    <h2>Order Details</h2><h3 class="pull-right">Order # {{isset($orderDetails[0]['service_orders_id']) ? str_pad($orderDetails[0]['service_orders_id'], 6, "0", STR_PAD_LEFT) : ''}}</h3>
                </div>
                <hr>
                <div class="row">
                    <div class="col-xs-6">
                        <address>
                            <strong>Ordered By:</strong><br>
                            {{isset($orderDetails[0]['customer_name']) ? $orderDetails[0]['customer_name'] : ''}}
                        <br>
                            <strong><b>Task:</b></strong>
                            {{ (isset($orderDetails[0]['service_pricing_title']) && $orderDetails[0]['service_pricing_title']) ? $orderDetails[0]['service_pricing_title'] : $orderDetails[0]['category_name'] }}
                        <br>
                            <strong><b>Task date</b></strong>
                            {{ isset($orderDetails[0]['request_order_date']) ? $orderDetails[0]['request_order_date']  : $orderDetails[0]['service_date'] }}  ||
                            {{ isset($orderDetails[0]['request_order_time']) ? $orderDetails[0]['request_order_time'] : $orderDetails[0]['service_time']}}
                        <br>
                            <strong><b>Task Location</b></strong>
                            {{ isset($orderDetails[0]['request_order_address']) ? $orderDetails[0]['request_order_address'] : $orderDetails[0]['order_delivered_location'] }}

                        </address>
                    </div>
                    <div class="col-xs-6 text-right">
                        <address>
                            <strong>Order Date:</strong><br>
                            {{isset($orderDetails[0]['created_at']) ? \Carbon\Carbon::parse($orderDetails[0]['created_at'])->format('j F, Y') : ''}}<br><br>
                        </address>
                    </div>
                </div>

            </div>
        </div>
            <input type="hidden" name="order_id" class="order_id" value="{{isset($orderDetails[0]['request_order_details_id']) ? $orderDetails[0]['request_order_details_id'] : $orderDetails[0]['order_details_id']}}">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title"><strong>Order summary</strong></h3>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-condensed orderDtlPreviewTable">
                                <thead>
                                    <tr class="bg-parent">
{{--                                        <td class="text-center" style="width: 20% !important;"><strong>Service Name</strong></td>--}}
{{--                                        <td class="text-center"><strong>Service Date</strong></td>--}}
                                        <td class="text-center"><strong>Provider</strong></td>
                                        <td class="text-center"><strong>Duration</strong></td>
                                        <td class="text-center"><strong>Price</strong></td>
{{--                                        <td class="text-center" style="width: 20% !important;"><strong>Location</strong></td>--}}
                                        <td class="text-center"><strong>Status</strong></td>

{{--                                        <td class="text-center"><strong>Action</strong></td>--}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @php  $count=0 @endphp
                                    @foreach($orderDetails as $key => $data)
                                        <tr>
{{--                                            <td class="text-left">{{ (isset($data['service_pricing_title']) && $data['service_pricing_title']) ? $data['service_pricing_title'] : $data['category_name'] }}</td>--}}
{{--                                            <td class="text-center">--}}
{{--                                                {{ isset($data['request_order_date']) ? $data['request_order_date']  : $data['order_date'] }} <br/>--}}
{{--                                                    {{ isset($data['request_order_time']) ? $data['request_order_time'] : $data['order_time']}}--}}
{{--                                            </td>--}}
                                            <td class="text-center">{{ $data['partner_name'] }}</td>
                                            <td class="text-center">{{ isset($data['service_order_working_hour']) ? $data['service_order_working_hour'] : 0  }}</td>
{{--                                            <td class="text-center" style="font-size: 11px !important;">{{ $data['order_delivered_location'] }}</td>--}}
                                            <td class="text-center">{{ ($data['service_pricing_currency_unit'] == 'euro' ? '€' : '$'). ' ' .$data['orders_items_type_cost'] }}</td>
                                            <td class="text-center orderitemStatusLable"><span class="label label-primary">{{ isset($data['order_items_status']) ? ucwords($data['order_items_status']) :  ucwords($data['order_request_status']) }}</span></td>
{{--                                            <td class="text-center orderItemTd">--}}
{{--                                                <span class="ordItmStsSpan">--}}
{{--                                                    @if($data['service_order_status'] == 'accepted')--}}
{{--                                                        @if($data['order_items_status'] == 'pending')--}}
{{--                                                        <a href="#" class="btn btn-xs tooltips btn-primary orderItemStatusBtn accptBtn" td_ord_id="{{ $data['id'] }}" title="Accept Service" td_ord_type="accepted">--}}
{{--                                                            <i class="fa fa-check-square-o" aria-hidden="true"></i>--}}
{{--                                                        </a>--}}
{{--                                                        <a href="#" class="btn btn-xs tooltips btn-danger orderItemStatusBtn rejectBtn" td_ord_id="{{ $data['id'] }}" title="Reject Service" td_ord_type="rejected">--}}
{{--                                                            <i class="fa fa-times" aria-hidden="true"></i>--}}
{{--                                                        </a>--}}
{{--                                                        @elseif($data['order_items_status'] == 'accepted')--}}
{{--                                                        <a href="#" class="btn btn-xs tooltips btn-info orderItemStatusBtn processBtn" td_ord_id="{{ $data['id'] }}" title="Process Start" td_ord_type="processed">--}}
{{--                                                            <i class="fa fa-wrench" aria-hidden="true"></i>--}}
{{--                                                        </a>--}}
{{--                                                        @elseif($data['order_items_status'] == 'processed')--}}
{{--                                                        <a href="#" class="btn btn-xs tooltips btn-success orderItemStatusBtn compltBtn" td_ord_id="{{ $data['id'] }}" title="Complete Service" td_ord_type="completed">--}}
{{--                                                            <i class="fa fa-thumbs-o-up" aria-hidden="true"></i>--}}
{{--                                                        </a>--}}
{{--                                                        @endif--}}
{{--                                                    @endif--}}
{{--                                                </span>--}}
{{--                                                    <a href="{{url('download-pdf') . '/' . $data['id'] }}" id="{{ $data['id'] }}" class="btn btn-xs tooltips btn-danger" target="_blank"><i class="fa fa-file-pdf-o"></i></a>--}}
{{--                                            </td>--}}
                                        </tr>
                                    @endforeach
{{--                                    <tr>--}}
{{--                                        <td colspan=4 class="thick-line"></td>--}}
{{--                                        <td class="thick-line text-right"><strong>Subtotal</strong></td>--}}
{{--                                        <td class="thick-line text-right">{{ $data['service_pricing_currency_unit'] . ' ' .$orderDetails[0]['service_order_amount'] }}</td>--}}
{{--                                        <td class="thick-line"></td>--}}
{{--                                    </tr>--}}
{{--                                    <tr>--}}
{{--                                        <td colspan=4 class="no-line"></td>--}}
{{--                                        <td class="no-line text-right"><strong>Tax</strong></td>--}}
{{--                                        <td class="no-line text-right">{{ $data['service_pricing_currency_unit'] . ' ' .$orderDetails[0]['service_order_tax_amount'] }}</td>--}}
{{--                                        <td class="no-line"></td>--}}
{{--                                    </tr>--}}
{{--                                    <tr>--}}
{{--                                        <td colspan=4 class="no-line"></td>--}}
{{--                                        <td class="no-line text-right"><strong>Total</strong></td>--}}
{{--                                        <td class="no-line text-right">{{ $data['service_pricing_currency_unit'] . ' ' .$orderDetails[0]['service_order_grand_total'] }}</td>--}}
{{--                                        <td class="no-line"></td>--}}
{{--                                    </tr>--}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@if(isset($orderDetails[0]['service_order_status']) && $orderDetails[0]['service_order_status'] == 'requested')
<div class="modal-footer">
{{--    <button type="button"  class="btn btn-success orderStatusBtn" btnAttr="accepted">--}}
{{--        Accept--}}
{{--    </button>--}}
{{--    <button type="submit" class="btn btn-danger orderStatusBtn" btnAttr="rejected">--}}
{{--        Reject--}}
{{--    </button>--}}
</div>
@endif
{{--data-dismiss="modal"--}}

