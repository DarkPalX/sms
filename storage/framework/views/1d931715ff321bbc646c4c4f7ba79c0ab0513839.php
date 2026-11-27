<?php $__env->startSection('pagecss'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/components/select-boxes.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/components/bs-filestyle.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/custom.css')); ?>" type="text/css" />
    <style type="text/css">
        .field-req {
            color: red;
        }

        .file-caption-name {
            font-family: 'Raleway', sans-serif;
            text-transform: uppercase;
            font-size: 14px;
        }
        ul.select2-selection__rendered {
            padding-right: 30px !important;
        }

        ul.select2-selection__rendered:after {
            content: "";
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border-top: 5px solid #333;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if(!Session::has('success')): ?>
    <section id="page-title" class="page-title-nobg">
        <div class="container clearfix">
            <h1>Supplier Registration</h1>
            <span>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">Supplier Registration</a></li>                      
            </ol>
        </div>
    </section>
<?php endif; ?>

    <section id="content">
        <div class="content-wrap">
            <div class="container clearfix">    
                <?php if(Session::has('success')): ?>
                    <div class="row justify-content-md-center">                        
                        <div class="col-sm-6">
                            <div class="feature-box fbox-center fbox-bg fbox-light fbox-effect">
                                <div class="fbox-icon">
                                    <a href="#"><i class="icon-line-check i-alt"></i></a>
                                </div>
                                <div class="fbox-content">
                                    <h3 class="text-success">Success<span class="subtitle text-secondary">We have received your application. Our representative will contact you via email for the next step of your application.</span></h3>
                                </div>
                            </div>
                        </div>                       
                    </div>
                <?php else: ?>
                    <div class="row">
                        <div class="col-12">
                            <h3>Register
                            <br><span class="small">Carefully fill up the fields below. All information are required.</span></h3>
                            <h6> <span style="color: red; margin-bottom: 15px;font-size:16px;">Note: </span>Selected territory cannot be change once you submit the form. </h6>
                        </div>                    
                        <div class="col-lg-9">
                            <form method="POST" enctype="multipart/form-data" action="<?php echo e(route('sp.submit-registration')); ?>" id="reg-form">
                                <?php echo csrf_field(); ?>
                                <div class="form-group row">
                                    <label for="text" class="col-sm-4 col-form-label">Company Name:  <span class="field-req">*</span></label>
                                    <div class="col-sm-8">
                                        <input class="form-control <?php if ($errors->has('company_name')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('company_name'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?> reg_input" name="company_name" type="text" placeholder="" value="<?php echo e(old('company_name')); ?>" id="vendor_name_field">
                                        <?php $__env->startComponent('components.error', ['inputName' => 'company_name']); ?><?php echo $__env->renderComponent(); ?>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="text" class="col-sm-4 col-form-label">Company Address: <span class="field-req">*</span></label>
                                    <div class="col-sm-8">
                                        <textarea class="form-control <?php if ($errors->has('company_address')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('company_address'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?> reg_input" name="company_address" rows="3"><?php echo e(old('company_address')); ?></textarea>
                                        <?php $__env->startComponent('components.error', ['inputName' => 'company_address']); ?><?php echo $__env->renderComponent(); ?>
                                    </div>
                                </div>
                               
                                <div class="form-group row">
                                    <label for="text" class="col-sm-4 col-form-label">Commodity: 
                                        <span class="field-req">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <select class="form-control reg_input" multiple="multiple" id="commodities" 
                                            name="commodities[]">                                       
                                          <?php $__empty_1 = true; $__currentLoopData = \App\SupplierModels\SupplierCategoryMaster::orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <option value="<?php echo e($c->name); ?>"><?php echo e($c->name); ?></option>
                                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                          <?php endif; ?>
                                        </select>
                                        <?php $__env->startComponent('components.error', ['inputName' => 'commodities']); ?><?php echo $__env->renderComponent(); ?>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="text" class="col-sm-4 col-form-label">Territory: <span class="field-req">*</span></label>
                                    <div class="col-sm-8">
                                        <div class="btn-group btn-group-toggle d-flex" data-toggle="buttons">
                                            <label class="btn btn-outline-secondary ls0 nott" for="new-application">
                                                <input type="radio" name="territory" autocomplete="off" value="Local" 
                                                <?php if(old('territory') == 'Local' || old('territory') == ''): ?> checked <?php endif; ?>> Local
                                            </label>
                                            <label class="btn btn-outline-secondary ls0 nott" for="update-information">
                                                <input type="radio" name="territory" autocomplete="off" value="Global" 
                                                <?php if(old('territory') == 'Global'): ?> checked <?php endif; ?>> Global
                                            </label>                                           
                                        </div>
                                         <?php $__env->startComponent('components.error', ['inputName' => 'territory']); ?><?php echo $__env->renderComponent(); ?>
                                    </div>
                                </div>
                                
                                <hr>
                                <div class="field_wrapper8 mt-3">

                                    <div class="form-group row">
                                        <label for="text" class="col-sm-4 col-form-label">Contact Person: <span class="field-req">*</span></label>
                                        <div class="col-sm-8">
                                            <input class="form-control <?php if ($errors->has('contact_person')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('contact_person'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?> reg_input" name="contact_person" type="text" value="<?php echo e(old('contact_person')); ?>">
                                            <?php $__env->startComponent('components.error', ['inputName' => 'contact_person']); ?><?php echo $__env->renderComponent(); ?>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="text" class="col-sm-4 col-form-label">Designation: <span class="field-req">*</span></label>
                                        <div class="col-sm-8">
                                            <input class="form-control <?php if ($errors->has('designation')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('designation'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?> reg_input" 
                                            name="designation" type="text" 
                                            value="<?php echo e(old('designation')); ?>">
                                            <?php $__env->startComponent('components.error', ['inputName' => 'designation']); ?><?php echo $__env->renderComponent(); ?>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="text" class="col-sm-4 col-form-label">Email Address: <span class="field-req">*</span></label>
                                        <div class="col-sm-8">
                                            <input type="email" 
                                            class="form-control email_ads <?php if ($errors->has('email')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('email'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?> reg_input" id="email_field" 
                                            name="email" placeholder="name@example.com" value="<?php echo e(old('email')); ?>">
                                            <?php $__env->startComponent('components.error', ['inputName' => 'email']); ?><?php echo $__env->renderComponent(); ?>
                                        </div>
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <div class="col-4"></div>
                                    <div class="col-8">
                                        <a href="javascript:void(0);" class="add_button8 btn btn-success mt-2" title="Add field">Add <i class="icon-plus-circle"></i></a>
                                    </div>
                                </div>

                                <hr>
                                
                                <!-- <div class="form-group row">
                                    <label for="upload" class="col-sm-4 col-form-label">Insert product samples: <span class="field-req">*</span></label>
                                    <div class="col-sm-8">
                                        <div class="btn-group btn-group-toggle d-flex" data-toggle="buttons">
                                            <label class="btn btn-outline-secondary ls0 nott" for="uploadImg">
                                                <input type="radio" name="uploads" id="uploadImg" value="Upload Image" onclick="ShowHideDiv2()" 
                                                <?php if(old('uploads') == 'Upload Image'): ?> checked <?php endif; ?>> Attached Items
                                            </label>
                                            <label class="btn btn-outline-secondary ls0 nott" for="uploadURL">
                                                <input type="radio" name="uploads" id="uploadURL" value="Upload URL" onclick="ShowHideDiv2()"
                                                <?php if(old('uploads') == 'Upload URL'): ?> checked <?php endif; ?>> Insert URL
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div id="upURL" style="display:none">
                                    <div class="field_wrapper11">
                                        <div class="upload">
                                            <div class="form-group row">
                                                <label for="text" class="col-md-4 col-form-label">Product URL:</label>
                                                <div class="col-md-7 col-9">
                                                    <input type="text" name="product_url1" id="product_url1" class="form-control required url <?php if ($errors->has('product_url1')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('product_url1'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" placeholder="https://" >
                                                    <?php $__env->startComponent('components.error', ['inputName' => 'product_url1']); ?><?php echo $__env->renderComponent(); ?>
                                                </div>
                                                <div class="col-md-1 col-3 text-right">
                                                    <a href="javascript:void(0);" class="remove_button11 btn btn-danger" title="Add field"><i class="icon-minus-circle"></i></a>
                                                </div>
                                            </div>
                                           
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-10">
                                            <a href="javascript:void(0);" class="add_button11 btn btn-success mt-2 btn-xs" title="Add field">Add Product <i class="icon-plus-circle"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div id="upIMG" style="display: none">
                                    <div class="row ">
                                        <div class="col-lg-8 bottommargin">
                                            <label class="small">Upload sample products, brochures, etc.</label><br>
                                            <input id="input-3" name="input2[]" type="file" class="file" multiple data-show-upload="false" data-show-caption="true" data-show-preview="true" onchange="fildeValidation()" accept="image/jpeg, image/png, application/pdf">
                                            <?php $__env->startComponent('components.error', ['inputName' => 'input2']); ?><?php echo $__env->renderComponent(); ?>
                                        </div>
                                        <div class="col-lg-4 bottommargin">
                                            <label class="small">Description</label><br>
                                            <textarea name="prod_description" id="prod_description" class="form-control <?php if ($errors->has('prod_description')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('prod_description'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" placeholder="Input product description, prices, sizes, etc." cols="30" rows="12"></textarea>
                                            <?php $__env->startComponent('components.error', ['inputName' => 'prod_description']); ?><?php echo $__env->renderComponent(); ?>
                                        </div>
                                    </div>         
                                </div> -->
                                
                                <div class="form-group row">
                                    
                                    <label for="text" class="col-sm-4 col-form-label">LIST SAMPLE PRODUCTS: <span class="field-req">*</span></label>
                                    <div class="col-sm-8">
                                        <label class="small">(Please separate each product in a new line)</label>
                                        <textarea class="form-control <?php if ($errors->has('product_list')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('product_list'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?> reg_input" rows="5" name="product_list"><?php echo e(old('product_list')); ?></textarea>
                                        <?php $__env->startComponent('components.error', ['inputName' => 'product_list']); ?><?php echo $__env->renderComponent(); ?>
                                    </div>

                                </div>

                                <div class="form-check row">
                                    <div class="col-sm-8 offset-md-4 mt-3 pl-4">
                                        <input class="form-check-input" type="checkbox" id="defaultCheck1" required="required">
                                        <label class="form-check-label" for="defaultCheck1">
                                            I hereby attest to the correctness and accuracy of the information given above. 
                                        </label>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group row">
                                    <div class="col-sm-4"></div>
                                    <div class="col-sm-8">                                        
                                        <div class="g-recaptcha" data-sitekey="<?php echo e(\Setting::info()->google_recaptcha_sitekey); ?>"></div>
                                        <label class="control-label text-danger" for="g-recaptcha-response" id="catpchaError" style="display:none;"><i class="fa fa-times-circle-o"></i>The Captcha field is required.</label></br>
                                        <?php if($errors->has('g-recaptcha-response')): ?>
                                            <?php $__currentLoopData = $errors->get('g-recaptcha-response'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <label class="control-label text-danger" for="g-recaptcha-response"><i class="fa fa-times-circle-o"></i><?php echo e($message); ?></label></br>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                
                                <input type="text" name="website_bot" style="display:none">

                                <hr>
                                <div class="form-group row">
                                    <div class="col-sm-10 text-center">
                                        <button type="submit" class="btn btn-primary" id="btn-reg">Register</button>
                                        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-secondary">Cancel</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-3">
                            <div class="border rounded p-3">
                                <div class="style-msg alertmsg">
                                    <div class="sb-msg"><i class="icon-warning-sign"></i>By submitting your data, you agree to our <a href="/sp/terms-and-conditions">Terms</a>  and that you have read our <a href="/sp/privacy-policy">Data Use Policy</a>.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
            </div>

        </div>

    </section>
    
   
<?php $__env->stopSection(); ?>

<?php $__env->startSection('pagejs'); ?>
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/components/select-boxes.js')); ?>"></script>
    <script src="https://www.google.com/recaptcha/api.js?hl=en" async="" defer="" ></script>
    <script type="text/javascript">
        var _route_email = "<?php echo route('validate.email'); ?>";
        var _token = "<?php echo csrf_token(); ?>";
        var input_valid = true;

        function checkEmailExist(email, evt) {

            $.ajax({
                data: {"email" : email, "_token" : _token},
                type: "POST",
                url: "<?php echo route('validate.email'); ?>",
                success: function(returnData) {

                        _html  = '<span class="invalid-feedback" role="alert" style="display: block;">';
                        _html += '<strong>The email is already taken.</strong></span>';

                    if(returnData.exist) {
                        $(evt).addClass('is-invalid');  
                        if(!$(evt).siblings("span").hasClass('invalid-feedback')) 
                            $(evt).parent().append(_html);                        
                    } else {
                        $(evt).removeClass('is-invalid');  
                        if($(evt).siblings("span").hasClass('invalid-feedback'))
                            $(evt).siblings("span").remove();                        
                    }
                }

            });

        }

        function checkVendorExist(name) {

            $.ajax({
                data: {"name" : name, "_token" : _token},
                type: "POST",
                url: "<?php echo route('validate.vendor'); ?>",
                success: function(returnData) {

                        _html  = '<span class="invalid-feedback" role="alert" style="display: block;">';
                        _html += '<strong>The vendor name is already taken.</strong></span>';

                    if(returnData.exist) {
                        $('#vendor_name_field').addClass('is-invalid');  
                        input_valid = false;
                        if(!$('#vendor_name_field').siblings("span").hasClass('invalid-feedback')) 
                            $('#vendor_name_field').parent().append(_html);                        
                    } else {
                        $('#vendor_name_field').removeClass('is-invalid');  
                        input_valid = true;
                        if($('#vendor_name_field').siblings("span").hasClass('invalid-feedback')) 
                            $('#vendor_name_field').siblings("span").remove();
                    }
                }

            });

        }

    </script>
    <script type="text/javascript" src="<?php echo e(asset('js/data/register_data.js')); ?>"></script>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.'.env('SP_TEMPLATE').'.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sms\resources\views/theme/pmc_sms/supplier-portal/pages/supplier/register.blade.php ENDPATH**/ ?>