@extends('layout.master')
@section('content')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/customer-order-details.css') }}"/>
   @inject('ACL', 'App\Repositories\RolePermissionForBlade')

   <h2>Customer Order Full History</h2>
   <button class="accordion">Order Details</button>
   <div class="panel">
       <table class="table">
           <tbody>
                <tr>
                    <th>Task Name</th>
                    <td>{{isset($orderDetails[0]['service_pricing_title']) ? $orderDetails[0]['service_pricing_title'] : $orderDetails[0]['category_name']}}</td>
                </tr>
                <tr>
                    <th>Task Details</th>
                    <td>{{ isset($orderDetails[0]['message']) ? $orderDetails[0]['message'] : '' }}</td>
                </tr>
                <tr>
                    <th>Additional comment</th>
                    <td>{{ isset($orderDetails[0]['additional_comment']) ? $orderDetails[0]['additional_comment'] : '' }}</td>
                </tr>
                <tr>
                    <th>Service Address</th>
                    <td>{{ isset($orderDetails[0]['service_order_customer_address']) ? $orderDetails[0]['service_order_customer_address'] : '' }}</td>
                </tr>
                @if(isset($orderDetails[0]['service_order_customer_delivery_address']) && $orderDetails[0]['service_order_customer_delivery_address'])
                    <tr>
                        <th>Delivery Address</th>
                        <td>{{ isset($orderDetails[0]['service_order_customer_delivery_address']) ? $orderDetails[0]['service_order_customer_delivery_address'] : '' }}</td>
                    </tr>
                @endif
                <tr>
                    <th>Service Date</th>
                    <td>{{ isset($orderDetails[0]['order_date']) ? $orderDetails[0]['order_date'] : '' }}</td>
                </tr>
                <tr>
                    <th>Service Time</th>
                    <td>{{ isset($orderDetails[0]['order_time']) ? $orderDetails[0]['order_time'] : '' }}</td>
                </tr>
                <tr>
                    <th>Service Duration</th>
                    <td>{{ isset($orderDetails[0]['service_order_working_hour']) ? $orderDetails[0]['service_order_working_hour'] : 0 }}</td>
                </tr>
                <tr>
                    <th>Service Price</th>
                    <td>{{ isset($orderDetails[0]['service_order_grand_total']) ? $orderDetails[0]['service_order_grand_total'] : 0 }}</td>
                </tr>
           </tbody>
       </table>
   </div>

    <button class="accordion">Selected Partner</button>
    <div class="panel">
        <table class="table">
            <tbody>
            @if($orderDetails[0]['partner_id'] && $orderDetails[0]['partner_id'])
                <tr>
                    <th>Partner Name</th>
                    <td>{{isset($orderDetails[0]['partner_name']) ? $orderDetails[0]['partner_name'] : ''}}</td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>

   <button class="accordion">Invitation List</button>
   <div class="panel">
       <table class="table">
           <tbody>
           @if(!empty($invitationList))
               @foreach($invitationList as $invite)
                   <tr>
                       <td colspan="2" style="text-align: center;">Offer From {{$invite['partner_name'] }}</td>
                   </tr>
                   <tr>
                       <th>Service Duration</th>
                       <td>{{isset($invite['orders_items_hourly_cost']) ? $invite['orders_items_hourly_cost'] : ''}}</td>
                   </tr>
                   <tr>
                       <th>Service Cost</th>
                       <td>{{isset($invite['orders_items_cost']) ? $invite['orders_items_cost'] : ''}}</td>
                   </tr>
                   <tr>
                       <th>Offer status</th>
                       <td>{{isset($invite['offer_status']) ? $invite['offer_status'] : ''}}</td>
                   </tr>
               @endforeach
           @endif
           </tbody>
       </table>
   </div>

    <button class="accordion">Message List</button>
    <div class="panel">
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
    </div>

@endsection
