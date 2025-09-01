<?php // print_r($general['error']); exit;   ?>
<div class="col-xs-12 col-lg-12 dashboard">
    <div class="row">
        <div class="col-xs-12 col-lg-3">
            &nbsp;
        </div>

        <div class="col-xs-12 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Type your old and new password</h4>
                </div>

                <div class="card-body collapse in">
                    <div class="card-block">
                        <?php if (isset($pass_changed) && $pass_changed == "1") { ?>
                            <div class="alert alert-success no-border" id="login_error">
                                <span class="text-semibold" lang="en">Password have been changed</span>
                            </div>

                        <?php } else { ?>
                            <form class="form-horizontal form-simple" action="<?php echo base_url('admin/Users/changePassword') ?>" method="post" novalidate>
                                <?php if (isset($general['error'])) { ?>
                                    <div class="alert alert-danger no-border" id="login_error">
                                        <button type="button" class="close" data-dismiss="alert">
                                            <span>×</span><span class="sr-only" lang="en">Close</span></button>
                                        <span class="text-semibold" lang="en"><strong>Error!</strong> <?php echo $general['error']; ?></span>
                                    </div>
                                <?php } ?>

                                <fieldset class="form-group position-relative has-icon-left">
                                    <input type="password" class="form-control" id="old_password" name="old_password" placeholder="Your Old Password" required value="">
                                </fieldset>
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Your New Password" required value="">
                                </fieldset>

                                <button type="submit" class="btn btn-outline-primary btn-block">
                                    Change !
                                </button>
                            </form>
                        <?php } ?>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-xs-12 col-lg-3">
            &nbsp;
        </div>
    </div>
</div>