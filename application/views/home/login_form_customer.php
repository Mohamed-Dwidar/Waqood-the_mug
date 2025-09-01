<div class="card-body collapse in">
    <div class="card-block">
        <form class="form-horizontal form-simple" id="customer_login_form" action="<?php echo base_url('login')?>" method="post" novalidate>
            <?php if(isset($error)){ ?>
                <div class="alert alert-danger no-border"  id="login_error">
                    <button type="button" class="close" data-dismiss="alert"><span>×</span><span class="sr-only" lang="en">Close</span></button>
                    <span class="text-semibold" lang="en"><strong>Error!</strong> <?php echo $error; ?></span>
                </div>
            <?php } ?>



            <fieldset class="form-group position-relative has-icon-left">
                <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="<?php echo isset($email) ? $email : '' ?>" required>
                <div class="form-control-position">
                    <i class="icon-email2"></i>
                </div>
            </fieldset>
            <fieldset class="form-group position-relative has-icon-left">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                <div class="form-control-position">
                    <i class="icon-lock2"></i>
                </div>
            </fieldset>
            <fieldset class="form-group row">
                <div class="col-md-6 col-xs-12 float-sm-right text-xs-right">
                    <a href="<?php echo base_url('customer/forgotPassword')?>" class="card-link">Forgot Password?</a></div>
            </fieldset>
            <button type="submit" class="btn btn-outline-primary btn-block">
                Login
            </button>
        </form>
    </div>
</div>