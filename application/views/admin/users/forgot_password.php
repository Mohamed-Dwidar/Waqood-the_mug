<div class="card-body collapse in">
    <div class="card-block">
        <?php if (isset($pass_sent) && $pass_sent == "1") { ?>
            <div class="alert alert-success no-border" id="login_error">
<!--                <button type="button" class="close" data-dismiss="alert">-->
<!--                    <span>×</span><span class="sr-only" lang="en">Close</span></button>-->
                <span class="text-semibold" lang="en">New password have been sent to your email</span>
            </div>

        <?php } else { ?>

            <form class="form-horizontal form-simple" action="<?php echo base_url('admin/forgotPassword') ?>" method="post" novalidate>
                <?php if (isset($error) && $error == "1") { ?>
                    <div class="alert alert-danger no-border" id="login_error">
                        <button type="button" class="close" data-dismiss="alert">
                            <span>×</span><span class="sr-only" lang="en">Close</span></button>
                        <span class="text-semibold" lang="en"><strong>Error!</strong> Email not found</span>
                    </div>
                <?php } ?>


                <fieldset class="form-group position-relative has-icon-left">
                    <input type="text" class="form-control" id="email" name="email" placeholder="Your Email" required>
                    <div class="form-control-position">
                        <i class="icon-email2"></i>
                    </div>
                </fieldset>

                <button type="submit" class="btn btn-outline-primary btn-block">
                    Send
                </button>
            </form>
        <?php } ?>

        <fieldset class="form-group row" style="margin-top:20px">
            <div class="col-md-6 col-xs-12 float-sm-right text-xs-right">
                <a href="<?php echo base_url('admin'); ?>" class="card-link">Return to Login</a></div>
        </fieldset>

    </div>
</div>