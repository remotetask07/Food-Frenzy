@if($customFields)
    <h5 class="col-12 pb-4">{!! trans('lang.main_fields') !!}</h5>
@endif
<div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">
    <!-- Name Field -->
    <div class="form-group row ">
        {!! Form::label('name', trans("lang.restaurant_name"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::text('name', null,  ['class' => 'form-control','placeholder'=>  trans("lang.restaurant_name_placeholder")]) !!}
            <div class="form-text text-muted">
                {{ trans("lang.restaurant_name_help") }}
            </div>
        </div>
    </div>
    <!-- cuisines Field -->
    <div class="form-group row ">
        {!! Form::label('cuisines[]', trans("lang.restaurant_cuisines"),['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::select('cuisines[]', $cuisine, $cuisinesSelected, ['class' => 'select2 form-control' , 'multiple'=>'multiple']) !!}
            <div class="form-text text-muted">{{ trans("lang.restaurant_cuisines_help") }}</div>
        </div>
    </div>
    @hasanyrole('admin|manager')
    <!-- Users Field -->
    <div class="form-group row ">
        {!! Form::label('drivers[]', trans("lang.restaurant_drivers"),['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::select('drivers[]', $drivers, $driversSelected, ['class' => 'select2 form-control' , 'multiple'=>'multiple']) !!}
            <div class="form-text text-muted">{{ trans("lang.restaurant_drivers_help") }}</div>
        </div>
    </div>

    <!-- Restaurant delivery_fee Field -->
    <div class="form-group row ">
        {!! Form::label('delivery_fee', trans("lang.restaurant_delivery_fee"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::number('delivery_fee', null,  ['class' => 'form-control','step'=>'any','placeholder'=>  trans("lang.restaurant_delivery_fee_placeholder")]) !!}
            <div class="form-text text-muted">
                {{ trans("lang.restaurant_delivery_fee_help") }}
            </div>
        </div>
    </div>

    <!-- Admin delivery_fee Field -->
    <div class="form-group row ">
        {!! Form::label('foodfrenzy_delivery_fee', trans("lang.admin_delivery_fee"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::number('foodfrenzy_delivery_fee', null,  ['class' => 'form-control','step'=>'any','placeholder'=>  trans("lang.admin_delivery_fee_placeholder")]) !!}
            <div class="form-text text-muted">
                {{ trans("lang.admin_delivery_fee_help") }}
            </div>
        </div>
    </div>    

    <!-- delivery_range Field -->
    <div class="form-group row ">
        {!! Form::label('delivery_range', trans("lang.restaurant_delivery_range"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::number('delivery_range', null,  ['class' => 'form-control', 'step'=>'any','placeholder'=>  trans("lang.restaurant_delivery_range_placeholder")]) !!}
            <div class="form-text text-muted">
                {{ trans("lang.restaurant_delivery_range_help") }}
            </div>
        </div>
    </div>

    <!-- default_tax Field -->
    <div class="form-group row ">
        {!! Form::label('default_tax', trans("lang.restaurant_default_tax"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::number('default_tax', null,  ['class' => 'form-control', 'step'=>'any','placeholder'=>  trans("lang.restaurant_default_tax_placeholder")]) !!}
            <div class="form-text text-muted">
                {{ trans("lang.restaurant_default_tax_help") }}
            </div>
        </div>
    </div>

    @endhasanyrole

    <!-- Phone Field -->
    <div class="form-group row ">
        {!! Form::label('phone', trans("lang.restaurant_phone"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::text('phone', null,  ['class' => 'form-control','placeholder'=>  trans("lang.restaurant_phone_placeholder")]) !!}
            <div class="form-text text-muted">
                {{ trans("lang.restaurant_phone_help") }}
            </div>
        </div>
    </div>

    <!-- Mobile Field -->
    <div class="form-group row ">
        {!! Form::label('mobile', trans("lang.restaurant_mobile"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::text('mobile', null,  ['class' => 'form-control','placeholder'=>  trans("lang.restaurant_mobile_placeholder")]) !!}
            <div class="form-text text-muted">
                {{ trans("lang.restaurant_mobile_help") }}
            </div>
        </div>
    </div>

    <!-- Address Field -->
    <div class="form-group row ">
        {!! Form::label('address', trans("lang.restaurant_address"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::text('address', null,  ['class' => 'form-control','placeholder'=>  trans("lang.restaurant_address_placeholder")]) !!}
            <div class="form-text text-muted">
                {{ trans("lang.restaurant_address_help") }}
            </div>
        </div>
    </div>

    <!-- Latitude Field -->
    <div class="form-group row ">
        {!! Form::label('latitude', trans("lang.restaurant_latitude"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::text('latitude', null,  ['class' => 'form-control','placeholder'=>  trans("lang.restaurant_latitude_placeholder")]) !!}
            <div class="form-text text-muted">
                {{ trans("lang.restaurant_latitude_help") }}
            </div>
        </div>
    </div>

    <!-- Longitude Field -->
    <div class="form-group row ">
        {!! Form::label('longitude', trans("lang.restaurant_longitude"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::text('longitude', null,  ['class' => 'form-control','placeholder'=>  trans("lang.restaurant_longitude_placeholder")]) !!}
            <div class="form-text text-muted">
                {{ trans("lang.restaurant_longitude_help") }}
            </div>
        </div>
    </div>


</div>
<div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">

    <!-- Image Field -->
    <div class="form-group row">
        {!! Form::label('image', trans("lang.restaurant_image"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            <div style="width: 100%" class="dropzone image" id="image" data-field="image">
                <input type="hidden" name="image">
            </div>
            <a href="#loadMediaModal" data-dropzone="image" data-toggle="modal" data-target="#mediaModal" class="btn btn-outline-{{setting('theme_color','primary')}} btn-sm float-right mt-1">{{ trans('lang.media_select')}}</a>
            <div class="form-text text-muted w-50">
                {{ trans("lang.restaurant_image_help") }}
            </div>
        </div>
    </div>
    @prepend('scripts')
        <script type="text/javascript">
            var var15671147011688676454ble = '';
            @if(isset($restaurant) && $restaurant->hasMedia('image'))
                var15671147011688676454ble = {
                name: "{!! $restaurant->getFirstMedia('image')->name !!}",
                size: "{!! $restaurant->getFirstMedia('image')->size !!}",
                type: "{!! $restaurant->getFirstMedia('image')->mime_type !!}",
                collection_name: "{!! $restaurant->getFirstMedia('image')->collection_name !!}"
            };
                    @endif
            var dz_var15671147011688676454ble = $(".dropzone.image").dropzone({
                    url: "{!!url('uploads/store')!!}",
                    addRemoveLinks: true,
                    maxFiles: 1,
                    init: function () {
                        @if(isset($restaurant) && $restaurant->hasMedia('image'))
                        dzInit(this, var15671147011688676454ble, '{!! url($restaurant->getFirstMediaUrl('image','thumb')) !!}')
                        @endif
                    },
                    accept: function (file, done) {
                        dzAccept(file, done, this.element, "{!!config('medialibrary.icons_folder')!!}");
                    },
                    sending: function (file, xhr, formData) {
                        dzSending(this, file, formData, '{!! csrf_token() !!}');
                    },
                    maxfilesexceeded: function (file) {
                        dz_var15671147011688676454ble[0].mockFile = '';
                        dzMaxfile(this, file);
                    },
                    complete: function (file) {
                        dzComplete(this, file, var15671147011688676454ble, dz_var15671147011688676454ble[0].mockFile);
                        dz_var15671147011688676454ble[0].mockFile = file;
                    },
                    removedfile: function (file) {
                        dzRemoveFile(
                            file, var15671147011688676454ble, '{!! url("restaurants/remove-media") !!}',
                            'image', '{!! isset($restaurant) ? $restaurant->id : 0 !!}', '{!! url("uplaods/clear") !!}', '{!! csrf_token() !!}'
                        );
                    }
                });
            dz_var15671147011688676454ble[0].mockFile = var15671147011688676454ble;
            dropzoneFields['image'] = dz_var15671147011688676454ble;
        </script>
    @endprepend

    <!-- Description Field -->
    <div class="form-group row ">
        {!! Form::label('description', trans("lang.restaurant_description"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::textarea('description', null, ['class' => 'form-control','placeholder'=>
             trans("lang.restaurant_description_placeholder")  ]) !!}
            <div class="form-text text-muted">{{ trans("lang.restaurant_description_help") }}</div>
        </div>
    </div>
    <!-- Information Field -->
    <div class="form-group row ">
        {!! Form::label('information', trans("lang.restaurant_information"), ['class' => 'col-3 control-label text-right']) !!}
        <div class="col-9">
            {!! Form::textarea('information', null, ['class' => 'form-control','placeholder'=>
             trans("lang.restaurant_information_placeholder")  ]) !!}
            <div class="form-text text-muted">{{ trans("lang.restaurant_information_help") }}</div>
        </div>
    </div>
   
    <!-- 'Boolean closed Field' -->
    <div class="form-group row ">
        {!! Form::label('closed', trans("lang.restaurant_closed"),['class' => 'col-3 control-label text-right']) !!}
        <div class="checkbox icheck">
            <label class="col-9 ml-2 form-check-inline">
                {!! Form::hidden('closed', 0) !!}
                {!! Form::checkbox('closed', 1, null) !!}
            </label>
        </div>
    </div>

    <!-- 'Boolean available_for_delivery Field' -->
    <div class="form-group row ">
        {!! Form::label('available_for_delivery', trans("lang.restaurant_available_for_delivery"),['class' => 'col-3 control-label text-right']) !!}
        <div class="checkbox icheck">
            <label class="col-9 ml-2 form-check-inline">
                {!! Form::hidden('available_for_delivery', 0) !!}
                {!! Form::checkbox('available_for_delivery', 1, null) !!}
            </label>
        </div>
    </div>    
  
</div>

<!-- ===============================================================================================  -->

<!-- Pan Card Field -->
<div class="col-12 custom-field-container">  

    {{-- <div class="form-group row"> --}}
        <h5  style="margin-top: 20px">{!! trans('lang.pan_area') !!}</h5>
        <div class="col-10"><span class="form-text text-muted" style="font-size: 16px; margin-top: 20px">{!! trans('lang.pan_area_desc_help') !!}</span></div>

        <a href="#" data-toggle="tooltip" data-html="true" data-placement="bottom" title="
        <div class='tooltip-inner'>
            <p> 1. Enter the PAN details of an individual or company, whoever has the legal rights of your restaurant</p>
             <p>2. Legal entity name should be same on both PAN card and GST certificate (if applicable)</p>
             <p>3. Legal entity address will be used for sending legal documents in future</p>
             <p>4. Uploading blurred or cropped image may lead to delay in onboarding of your restaurant</p>
       </div>        
        "><b style="font-size: 20px; color: red">?</b></a>  
        <script>
            $(document).ready(function(){
                // var style = document.createElement('style');
                // document.head.appendChild(style);
              $('[data-toggle="tooltip"]').tooltip();

            //   style.innerHTML = '*[data-tooltip]::after { left: ' + x + 'px; top: ' + y + 'px  }'
            });
        </script>        

      
    {{-- </div> --}}
    <!-- Pan Field -->
    <div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">

        <!-- Restaurant Id Field -->
        {{-- <div class="form-group row ">
            {!! Form::label('restaurant_id', trans("lang.order_user_id"),['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::select('restaurant_id', $restaurant, null, ['class' => 'select2 form-control']) !!}
                <div class="form-text text-muted">{{ trans("lang.order_user_id_help") }}</div>
            </div>
        </div>   --}}

        <!-- Pan Number -->
        <div class="form-group row" style="margin-top: 50px">
            {!! Form::label('pan_number', trans("lang.pan_number"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::text('pan_number', null,  ['class' => 'form-control','placeholder'=>  trans("lang.pan_number_placeholder")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.pan_number_help") }}
                </div>
            </div>
        </div>

        <!-- Legal entity name -->
        {{-- <div class="form-group row ">
            {!! Form::label('entity_name', trans("lang.entity_name"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::text('entity_name', null,  ['class' => 'form-control','placeholder'=>  trans("lang.entity_name_placeholder")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.entity_name_help") }}
                </div>
            </div>
        </div>         --}}
        
        <!-- Address Field -->
        {{-- <div class="form-group row ">
                {!! Form::label('entity_address', trans("lang.entity_address"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::text('entity_address', null,  ['class' => 'form-control','placeholder'=>  trans("lang.entity_address_placeholder")]) !!}
                <div class="form-text text-muted">
                        {{ trans("lang.entity_address_help") }}
                </div>
            </div>
        </div>  --}}
        <!-- //Address Field -->       
    </div>

    <div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">

        <!-- User Id Field -->
        {{-- <div class="form-group row ">
            {!! Form::label('user_id', trans("lang.order_user_id"),['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::select('user_id', $user, null, ['class' => 'select2 form-control']) !!}
                <div class="form-text text-muted">{{ trans("lang.order_user_id_help") }}</div>
            </div>
        </div> --}}

        <!-- Pan Card Image -->
        <div class="form-group row" style="margin-top: 50px">
            {!! Form::label('pan_image', trans("lang.pan_image"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                <div style="width: 100%, height: 80px" class="dropzone pan_image" id="pan_image" data-field="pan_image">
                    <input type="hidden" name="pan_image">
                </div>
                  {{-- <a href="#loadMediaModal" data-dropzone="image" data-toggle="modal" data-target="#mediaModal" class="btn btn-outline-{{setting('theme_color','primary')}} btn-sm float-right mt-1">{{ trans('lang.media_select')}}</a>  --}}
                <div class="form-text text-muted w-80">
                    {{ trans("lang.pan_image_help") }}
                </div>
            </div>
        </div> <!-- //Pan Card Image -->  

        @prepend('scripts')
                <script type="text/javascript">
                    var var15671147011688676454ble = '';
                    @if(isset($restaurant) && $restaurant->hasMedia('pan_image'))
                        var15671147011688676454ble = {
                        name: "{!! $restaurant->getFirstMedia('pan_image')->name !!}",
                        size: "{!! $restaurant->getFirstMedia('pan_image')->size !!}",
                        type: "{!! $restaurant->getFirstMedia('pan_image')->mime_type !!}",
                        collection_name: "{!! $restaurant->getFirstMedia('pan_image')->collection_name !!}"
                    };
                            @endif
                    var dz_var15671147011688676454ble = $(".dropzone.pan_image").dropzone({
                            url: "{!!url('uploads/store')!!}",
                            addRemoveLinks: true,
                            maxFiles: 1,
                            init: function () {
                                @if(isset($restaurant) && $restaurant->hasMedia('pan_image'))
                                dzInit(this, var15671147011688676454ble, '{!! url($restaurant->getFirstMediaUrl('pan_image','thumb')) !!}')
                                @endif
                            },
                            accept: function (file, done) {
                                dzAccept(file, done, this.element, "{!!config('medialibrary.icons_folder')!!}");
                            },
                            sending: function (file, xhr, formData) {
                                dzSending(this, file, formData, '{!! csrf_token() !!}');
                            },
                            maxfilesexceeded: function (file) {
                                dz_var15671147011688676454ble[0].mockFile = '';
                                dzMaxfile(this, file);
                            },
                            complete: function (file) {
                                dzComplete(this, file, var15671147011688676454ble, dz_var15671147011688676454ble[0].mockFile);
                                dz_var15671147011688676454ble[0].mockFile = file;
                            },
                            removedfile: function (file) {
                                dzRemoveFile(
                                    file, var15671147011688676454ble, '{!! url("restaurants/remove-media") !!}',
                                    'pan_image', '{!! isset($restaurant) ? $restaurant->id : 0 !!}', '{!! url("uplaods/clear") !!}', '{!! csrf_token() !!}'
                                );
                            }
                        });
                    dz_var15671147011688676454ble[0].mockFile = var15671147011688676454ble;
                    dropzoneFields['pan_image'] = dz_var15671147011688676454ble;
                </script>
        @endprepend        

    </div>

</div>

<!-- //GST Container -->
<div class="col-12 custom-field-container">
       
        <h5 style="margin-top: 20px">{!! trans('lang.gst_area') !!}</h5>
        <div class="col-10"><span class="form-text text-muted" style="font-size: 16px; margin-top: 20px">{!! trans('lang.gst_area_desc_help') !!}</span></div>

        <a href="#" data-toggle="tooltip" data-html="true" data-placement="bottom" title="
        <div class='tooltip-inner' style='max-width: 300px'>
            <p> 1. GSTIN number should be on the name of legal entity filled in PAN card section</p>
             <p>2. Uploading blurred or cropped image may lead to delay in onboarding of your restaurant</p>

       </div>        
        "><b style="font-size: 20px; color: red">?</b></a>  
        <script>
            $(document).ready(function(){
                // var style = document.createElement('style');
                // document.head.appendChild(style);
              $('[data-toggle="tooltip"]').tooltip();

            //   style.innerHTML = '*[data-tooltip]::after { left: ' + x + 'px; top: ' + y + 'px  }'
            });
        </script> 

    <div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column"> 
        <!-- GST Available option boolean-->
        <div class="form-group row" style="margin-top: 20px">           
            <h5 class="col-12 pb-4">{{ trans("lang.gst_is_registered_help") }}</h5>
            <div class="form-check">
                 {!! Form::radio('gst_is_registered', 1, null, ['onchange' => 'yes()']) !!}
            </div>
            {!! Form::label('yes', trans("lang.gst_is_registered"),['class' => 'col-3 control-label']) !!}

            
            <div class="form-check">
                {!! Form::radio('gst_is_registered', 0, null, ['onchange' => 'no()']) !!}
            </div>
            {!! Form::label('no', trans("lang.gst_not_registered"),['class' => 'col-3 control-label']) !!}
        </div>

        
            <div id="tc" style="background-color:aliceblue; border: 1px solid #dfe1e5; padding: 20px; box-shadow: none; border-radius: 5px; z-index: -1;box-shadow: 0 1px 2px rgba(0,0,0,0.15); transition: all 0.3s ease-in-out;">
                <div class="form-group row">
                    <div class="checkbox icheck">
                        <label class="col-9 ml-2 form-check-inline">
                            {!! Form::hidden('gst_tc_accepted', 0) !!}
                            {!! Form::checkbox('gst_tc_accepted', 1, null) !!}
                        </label>
                    </div>
                    {!! Form::label('gst_tc_accepted', trans("lang.gst_tc_acceptance"),['class' => 'col-9 control-label']) !!}
                    <hr/>
                </div>
                <div class="form-group row col-12 text-muted">
                    <p>1. &nbsp;&nbsp;I/We hereby declare that the particulars provided above and the documents provided along with this form are true, correct and complete to the best of our knowledge and belief and have been legally obtained from the respective issuing authorities.</p>
                    
                    <p>2. &nbsp;&nbsp;  I/We hereby declare that we are not required to obtain registration under the GST law as we do not meet the turnover threshold limit for registration as per the applicable GST law . In the event of registration taken by us under GST law, providing such registration information to Food Frenzy immediately shall be our responsibility.</p>
                    
                    <p>3. &nbsp;&nbsp;  In case of any change in any of the aforementioned particulars, we undertake to notify Food Frenzy immediately in writing. We shall be personally responsible and liable if any of the information mentioned above is found to be incorrect and we shall indemnify Food Frenzy for any loss incurred to that extent.</p>            
               </div>
            </div>
            @prepend('scripts')
               <script type="text/javascript">

                    function yes(str){
 
                        document.getElementById('tc').style.display = 'none';
                        document.getElementById('gst_number').style.display = 'block';
                    }
                    function no(sign){
 

                        document.getElementById('tc').style.display = 'block';
                        document.getElementById('gst_number').style.display = 'none';
                    }
               </script>
            @endprepend

        {{-- <script>
            $(document).ready(function() {
                // $("#isCheck").change(function () {
                    if ($("#yes").is(":checked")) {
                        // its chacked
                        $("#tc").hide();
                        $("#gst_number").show();
                    } else if($("#no").is(":checked")) {
                        //its not checked
                        $("#tc").sh();
                        $("#gst_number").show();
                    }
                // });              
            });
        </script> --}}

         <!-- // GST Available option boolean Field -->          
 
        <!-- GST Number Field-->
        <div id="gst_number" class="form-group row" style="margin-top: 20px">
            {!! Form::label('gst_number', trans("lang.gst_number"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::text('gst_number', null,  ['class' => 'form-control','placeholder'=>  trans("lang.gst_number_placeholder")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.gst_number_help") }}
                </div>
            </div>
        </div> <!-- //GST Number Field -->         
        <br>
    </div>

    <div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">
        <!-- GST certificate Image -->
        <div class="form-group row" style="margin-top: 20px">
            {!! Form::label('gst_certificate', trans("lang.gst_certificate"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                <div style="width: 100%, height: 80px" class="dropzone gst_certificate" id="gst_certificate" data-field="gst_certificate">
                    <input type="hidden" name="gst_certificate">
                </div>
                   {{-- <a href="#loadMediaModal" data-dropzone="gst_certificate" data-toggle="modal" data-target="#mediaModal" class="btn btn-outline-{{setting('theme_color','primary')}} btn-sm float-right mt-1">{{ trans('lang.media_select')}}</a> --}}
                <div class="form-text text-muted w-80">
                    {{ trans("lang.gst_certificate_help") }}
                </div>
            </div>
        </div> <!-- //GST certificate Image -->  

        @prepend('scripts')
            <script type="text/javascript">
                var var15671147011688676454ble = '';
                @if(isset($restaurant) && $restaurant->hasMedia('gst_certificate'))
                    var15671147011688676454ble = {
                    name: "{!! $restaurant->getFirstMedia('gst_certificate')->name !!}",
                    size: "{!! $restaurant->getFirstMedia('gst_certificate')->size !!}",
                    type: "{!! $restaurant->getFirstMedia('gst_certificate')->mime_type !!}",
                    collection_name: "{!! $restaurant->getFirstMedia('gst_certificate')->collection_name !!}"
                };
                        @endif
                var dz_var15671147011688676454ble = $(".dropzone.gst_certificate").dropzone({
                        url: "{!!url('uploads/store')!!}",
                        addRemoveLinks: true,
                        maxFiles: 1,
                        init: function () {
                            @if(isset($restaurant) && $restaurant->hasMedia('gst_certificate'))
                            dzInit(this, var15671147011688676454ble, '{!! url($restaurant->getFirstMediaUrl('gst_certificate','thumb')) !!}')
                            @endif
                        },
                        accept: function (file, done) {
                            dzAccept(file, done, this.element, "{!!config('medialibrary.icons_folder')!!}");
                        },
                        sending: function (file, xhr, formData) {
                            dzSending(this, file, formData, '{!! csrf_token() !!}');
                        },
                        maxfilesexceeded: function (file) {
                            dz_var15671147011688676454ble[0].mockFile = '';
                            dzMaxfile(this, file);
                        },
                        complete: function (file) {
                            dzComplete(this, file, var15671147011688676454ble, dz_var15671147011688676454ble[0].mockFile);
                            dz_var15671147011688676454ble[0].mockFile = file;
                        },
                        removedfile: function (file) {
                            dzRemoveFile(
                                file, var15671147011688676454ble, '{!! url("restaurants/remove-media") !!}',
                                'gst_certificate', '{!! isset($restaurant) ? $restaurant->id : 0 !!}', '{!! url("uplaods/clear") !!}', '{!! csrf_token() !!}'
                            );
                        }
                    });
                dz_var15671147011688676454ble[0].mockFile = var15671147011688676454ble;
                dropzoneFields['gst_certificate'] = dz_var15671147011688676454ble;
            </script>
        @endprepend          

    </div>    
</div> {{-- //=GST container enh here --}}

<!-- //Bank Container --> 
<div class="col-12 custom-field-container">
    <h5 style="margin-top: 20px">{!! trans('lang.bank_area') !!}</h5>
    <div class="col-10"><span class="form-text text-muted" style="font-size: 16px; margin-top: 20px">{!! trans('lang.bank_area_desc_help') !!}</span></div>

    <a href="#" data-toggle="tooltip" data-html="true" data-placement="bottom" title="
    <div class='tooltip-inner' style='max-width: 300px'>
        <p>1. Beneficiary name against the account should be same as legal entity name entered in PAN/GST section or trade name of business as mentioned on FSSAI certificate</p>
   </div>        
    "><b style="font-size: 20px; color: red">?</b></a>  
    <script>
        $(document).ready(function(){
            // var style = document.createElement('style');
            // document.head.appendChild(style);
          $('[data-toggle="tooltip"]').tooltip();

        //   style.innerHTML = '*[data-tooltip]::after { left: ' + x + 'px; top: ' + y + 'px  }'
        });
    </script>    
    
    <!-- Bank Field -->


    <div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column"> 
  
        <!-- Bank Account Number Field -->          
        <div class="form-group row" style="margin-top: 30px">
            {!! Form::label('account_number', trans("lang.bank_account_number"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::text('account_number', null,  ['class' => 'form-control','placeholder'=>  trans("lang.bank_account_number_placeholder")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.bank_account_number_help") }}
                </div>
            </div>
        </div> <!-- //Bank Account Number Field -->  

        <!-- IFSC CodeField -->         
        <div class="form-group row">
            {!! Form::label('ifsc_code', trans("lang.bank_ifsc_code"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::text('ifsc_code', null,  ['class' => 'form-control','placeholder'=>  trans("lang.bank_ifsc_code_placeholder")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.bank_ifsc_code_help") }}
                </div>
            </div>
        </div> <!-- //IFSC CodeField -->          

    </div> 


    <div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column"> 
        <!-- GST Available option boolean-->
        <!-- //GST Number Field -->          
        <div class="form-group row" style="margin-top: 30px">
            {!! Form::label('account_type', trans("lang.bank_account_type"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::text('account_type', null,  ['class' => 'form-control','placeholder'=>  trans("lang.bank_account_type_placeholder")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.bank_account_type_help") }}
                </div>
            </div>
        </div> <!-- //IFSC CodeField -->  

        <!-- GST Number Field-->
        <div class="form-group row">
            {{-- {!! Form::label('gst_number', trans("lang.gst_number"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::text('gst_number', null,  ['class' => 'form-control','placeholder'=>  trans("lang.gst_number_placeholder")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.gst_number_help") }}
                </div>
            </div> --}}
        </div> <!-- //GST Number Field -->         

    </div>    
    

</div>

<!-- //FSSAI Container -->  
<div class="col-12 custom-field-container">
    <h5 style="margin-top: 20px">{!! trans('lang.fssai_area') !!}</h5>
    <div class="col-10"><span class="form-text text-muted" style="font-size: 16px; margin-top: 20px">{!! trans('lang.fssai_desc_help') !!}</span></div>

    <a href="#" data-toggle="tooltip" data-html="true" data-placement="bottom" title="
    <div class='tooltip-inner' style='max-width: 300px'>
        <p>1. Name on FSSAI certificate should match either restaurant name, legal entity name on PAN card or trade name on GST certificate</p>
        <p>2. Address on FSSAI certificate or application should match the address of the restaurant</p>
        <p>3. Uploading blurred or cropped image may lead to delay in onboarding of your restaurant</p>
   </div>        
    "><b style="font-size: 20px; color: red">?</b></a>  
    <script>
        $(document).ready(function(){
            // var style = document.createElement('style');
            // document.head.appendChild(style);
          $('[data-toggle="tooltip"]').tooltip();

        //   style.innerHTML = '*[data-tooltip]::after { left: ' + x + 'px; top: ' + y + 'px  }'
        });
    </script> 

    
    <div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column"> 
        <!-- GST Available option boolean-->
        <!-- //GST Number Field -->          
        <div class="form-group row" style="margin-top: 30px">
            {!! Form::label('fssai_certificate_number', trans("lang.fssai_certificate_number"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::text('fssai_number', null,  ['class' => 'form-control','placeholder'=>  trans("lang.fssai_certificate_number_placeholder")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.fssai_certificate_number_help") }}
                </div>
            </div>
        </div> <!-- //GST Number Field -->  

        <!-- GST Number Field-->
        <div class="form-group row">
            {!! Form::label('expires_at', trans("lang.fssai_license_expiry_date"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::text('fssai_expiry_date', null,  ['class' => 'form-control datepicker', 'autocomplete'=>'off', 'placeholder'=>  trans("lang.fssai_license_expiry_date_placeholder")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.fssai_license_expiry_at_help") }}
                </div>
            </div>
        </div> <!-- //GST Number Field -->         

    </div> 
    

    <div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column"> 
        <!-- Fssai Image -->
        <div class="form-group row" style="margin-top: 30px">
            {!! Form::label('fssai_certificate', trans("lang.fssai_certificate"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                <div style="width: 100%, height: 80px" class="dropzone fssai_certificate" id="fssai_certificate" data-field="fssai_certificate">
                    <input type="hidden" name="fssai_certificate">
                </div>
                {{-- <!-- <a href="#loadMediaModal" data-dropzone="fssai_certificate" data-toggle="modal" data-target="#mediaModal" class="btn btn-outline-{{setting('theme_color','primary')}} btn-sm float-right mt-1">{{ trans('lang.media_select')}}</a> --> --}}
                <div class="form-text text-muted w-80">
                    {{ trans("lang.pan_image_help") }}
                </div>
            </div>
        </div> <!-- //Fssai certificate Image -->  

        @prepend('scripts')
            <script type="text/javascript">
                var var15671147011688676454ble = '';
                @if(isset($restaurant) && $restaurant->hasMedia('fssai_certificate'))
                    var15671147011688676454ble = {
                    name: "{!! $restaurant->getFirstMedia('fssai_certificate')->name !!}",
                    size: "{!! $restaurant->getFirstMedia('fssai_certificate')->size !!}",
                    type: "{!! $restaurant->getFirstMedia('fssai_certificate')->mime_type !!}",
                    collection_name: "{!! $restaurant->getFirstMedia('fssai_certificate')->collection_name !!}"
                };
                        @endif
                var dz_var15671147011688676454ble = $(".dropzone.fssai_certificate").dropzone({
                        url: "{!!url('uploads/store')!!}",
                        addRemoveLinks: true,
                        maxFiles: 1,
                        init: function () {
                            @if(isset($restaurant) && $restaurant->hasMedia('fssai_certificate'))
                            dzInit(this, var15671147011688676454ble, '{!! url($restaurant->getFirstMediaUrl('fssai_certificate','thumb')) !!}')
                            @endif
                        },
                        accept: function (file, done) {
                            dzAccept(file, done, this.element, "{!!config('medialibrary.icons_folder')!!}");
                        },
                        sending: function (file, xhr, formData) {
                            dzSending(this, file, formData, '{!! csrf_token() !!}');
                        },
                        maxfilesexceeded: function (file) {
                            dz_var15671147011688676454ble[0].mockFile = '';
                            dzMaxfile(this, file);
                        },
                        complete: function (file) {
                            dzComplete(this, file, var15671147011688676454ble, dz_var15671147011688676454ble[0].mockFile);
                            dz_var15671147011688676454ble[0].mockFile = file;
                        },
                        removedfile: function (file) {
                            dzRemoveFile(
                                file, var15671147011688676454ble, '{!! url("restaurants/remove-media") !!}',
                                'fssai_certificate', '{!! isset($restaurant) ? $restaurant->id : 0 !!}', '{!! url("uplaods/clear") !!}', '{!! csrf_token() !!}'
                            );
                        }
                    });
                dz_var15671147011688676454ble[0].mockFile = var15671147011688676454ble;
                dropzoneFields['fssai_certificate'] = dz_var15671147011688676454ble;
            </script>
        @endprepend          
       
    </div>     

    
</div>

<!-- ===============================================================================================  -->

@hasrole('admin')
<div class="col-12 custom-field-container">
    <h5 class="col-12 pb-4">{!! trans('lang.admin_area') !!}</h5>
    <div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">
        <!-- Users Field -->
        <div class="form-group row ">
            {!! Form::label('users[]', trans("lang.restaurant_users"),['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::select('users[]', $user, $usersSelected, ['class' => 'select2 form-control' , 'multiple'=>'multiple']) !!}
                <div class="form-text text-muted">{{ trans("lang.restaurant_users_help") }}</div>
            </div>
        </div>

    </div>
    <div style="flex: 50%;max-width: 50%;padding: 0 4px;" class="column">
        <!-- admin_commission Field -->
        <div class="form-group row ">
            {!! Form::label('admin_commission', trans("lang.restaurant_admin_commission"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::number('admin_commission', null,  ['class' => 'form-control', 'step'=>'any', 'placeholder'=>  trans("lang.restaurant_admin_commission_placeholder")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.restaurant_admin_commission_help") }}
                </div>
            </div>
        </div>
      <div class="form-group row ">
            {!! Form::label('direct_commission', trans("Direct commision"), ['class' => 'col-3 control-label text-right']) !!}
            <div class="col-9">
                {!! Form::number( 'direct_commission',null,  ['class' => 'form-control', 'step'=>'any', 'placeholder'=>  trans("0")]) !!}
                <div class="form-text text-muted">
                    {{ trans("lang.restaurant_admin_commission_help") }}
                </div>
            </div>
        </div>
        <div class="form-group row ">
            {!! Form::label('active', trans("lang.restaurant_active"),['class' => 'col-3 control-label text-right']) !!}
            <div class="checkbox icheck">
                <label class="col-9 ml-2 form-check-inline">
                    {!! Form::hidden('active', 0) !!}
                    {!! Form::checkbox('active', 1, null) !!}
                </label>
            </div>
        </div>
    </div>
</div>
@endhasrole

@if($customFields)
    <div class="clearfix"></div>
    <div class="col-12 custom-field-container">
        <h5 class="col-12 pb-4">{!! trans('lang.custom_field_plural') !!}</h5>
        {!! $customFields !!}
    </div>
@endif
<!-- Submit Field -->
<div class="form-group col-12 text-right">
    <button type="submit" class="btn btn-{{setting('theme_color')}}"><i class="fa fa-save"></i> {{trans('lang.save')}} {{trans('lang.restaurant')}}</button>
    <a href="{!! route('restaurants.index') !!}" class="btn btn-default"><i class="fa fa-undo"></i> {{trans('lang.cancel')}}</a>
</div>


