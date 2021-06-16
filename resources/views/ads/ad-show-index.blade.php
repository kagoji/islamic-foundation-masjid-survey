@extends('layout.master')
@section('content')
   @inject('ACL', 'App\Repositories\RolePermissionForBlade')
   @inject('ACL', 'App\Repositories\RolePermissionForBlade')
   <div class="row col-xs-6" style="border:1px solid green; margin-left:5px; margin-top:2px" >  
	  <div class="row" style=" margin-top:10px" >
			<div class="col-xs-12">
				<div class="col-xs-1"></div>
				@foreach($top_ads as $ad)
					<div class="col-xs-2" style="border:1px solid yellow">
						<a href="{{$ad->redirect_url}}">
						@if($ad->image->image_name)
							@php
								$img = explode('.', $ad->image->image_name);
								$ext = $img[count($img)-1];
								if(in_array($ext, ['jpg', 'jpeg', 'svg', 'png','gif'])) {
							@endphp
									<image class="img-responsive"  src="{{asset('images/ad-images/'.$ad->image->image_name)}}" alter="{{$ad->title}}" />
							@php
								}
								else if(in_array($ext, ['mp4','mpeg','3gp'])) {
							@endphp
									 <video controls autoplay style="width:80px">
									  <source  src="{{asset('images/ad-images/'.$ad->image->image_name)}}" type="video/{{$ext}}">
									  Not support
									</video> 
							@php
								}
							@endphp
							
						@else
							{{$ad->title}}
						@endif
						</a>
					</div>
				@endforeach
				<div class="col-xs-1"></div>
			</div>
	   </div>
	   <div class="row" style="min-height:300px;">
			<div class="col-md-9 col-sm-8 col-xs-8" style="margin:auto">
				<h1></h1>
			</div>
			<div class="col-md-3 col-sm-4 col-xs-4" style="padding:50px 0px">

					<div class="col-xs-12" id="right_top">
							@foreach($right_top_ads as $ad)
							<a href="{{$ad->redirect_url}}"  style="width:100px; height:100px">
							@if($ad->image->image_name)
								@php
									$img = explode('.', $ad->image->image_name);
									$ext = $img[count($img)-1];
									if(in_array($ext, ['jpg', 'jpeg', 'svg', 'png','gif'])) {
								@endphp
										<image class="img-responsive"  src="{{asset('images/ad-images/'.$ad->image->image_name)}}" alter="{{$ad->title}}" />
								@php
									}
									else if(in_array($ext, ['mp4','mpeg','3gp'])) {
								@endphp
										 <video controls autoplay style="width:80px">
										  <source  src="{{asset('images/ad-images/'.$ad->image->image_name)}}" type="video/{{$ext}}">
										  Not support
										</video> 
								@php
									}
								@endphp
								
							@else
								{{$ad->title}}
							@endif
							</a>
						@endforeach
					</div>
					<div class="col-xs-12" id="right_2top">
						@foreach($right_2top_ads as $ad)
						<a href="{{$ad->redirect_url}}"  style="width:100px; height:100px">
						@if($ad->image->image_name)
							@php
								$img = explode('.', $ad->image->image_name);
								$ext = $img[count($img)-1];
								if(in_array($ext, ['jpg', 'jpeg', 'svg', 'png','gif'])) {
							@endphp
									<image class="img-responsive"  src="{{asset('images/ad-images/'.$ad->image->image_name)}}" alter="{{$ad->title}}" />
							@php
								}
								else if(in_array($ext, ['mp4','mpeg','3gp'])) {
							@endphp
									 <video controls autoplay style="width:80px">
									  <source  src="{{asset('images/ad-images/'.$ad->image->image_name)}}" type="video/{{$ext}}">
									  Not support
									</video> 
							@php
								}
							@endphp
							
						@else
							{{$ad->title}}
						@endif
						</a>
					@endforeach
				</div>

			</div>
	   </div>
	   <div class="row" style="margin-bottom:10px">
			<div class="col-xs-12">
				<div class="col-xs-1"></div>
				@foreach($footer_ads as $ad)
					<div class="col-xs-2" style="border:1px solid yellow">
						<a href="{{$ad->redirect_url}}">
						@if($ad->image->image_name)
							@php
								$img = explode('.', $ad->image->image_name);
								$ext = $img[count($img)-1];
								if(in_array($ext, ['jpg', 'jpeg', 'svg', 'png','gif'])) {
							@endphp
									<image class="img-responsive"  src="{{asset('images/ad-images/'.$ad->image->image_name)}}" alter="{{$ad->title}}" />
							@php
								}
								else if(in_array($ext, ['mp4','mpeg','3gp'])) {
							@endphp
									 <video controls autoplay style="width:80px">
									  <source  src="{{asset('images/ad-images/'.$ad->image->image_name)}}" type="video/{{$ext}}">
									  Not support
									</video> 
							@php
								}
							@endphp
							
						@else
							{{$ad->title}}
						@endif
						</a>
					</div>
				@endforeach
				<div class="col-xs-1"></div>
			</div>
		</div>
	</div>
@endsection
