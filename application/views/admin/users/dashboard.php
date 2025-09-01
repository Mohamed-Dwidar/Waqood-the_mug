<div class="col-xs-12 col-lg-12 dashboard">
    <div class="row">
        <div class="col-xs-12 col-lg-1">
            &nbsp;
        </div>

        <div class="col-lg-5 col-xs-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><a href="<?php echo base_url('admin/Customers'); ?>">Total Number of Customers</a>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="card-block">
                        <div class="col-lg-5 col-xs-12" style="text-align: center;">
                            <i class="icon-users3"></i>
                        </div>
                        <div class="col-lg-7 col-xs-12 val">
                            <?php echo $customers[0]['customers_count']; ?> Customer
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 col-xs-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><a href="<?php echo base_url('admin/customers/haveBalance'); ?>">Balance</a></h4>
                </div>
                <div class="card-body">
                    <div class="card-block">
                        <div class="col-lg-5 col-xs-12" style="text-align: center;">
                            <i class="icon-credit-card"></i>
                        </div>
                        <div class="col-lg-7 col-xs-12 val">
                            <?php echo $customers[0]['sum_balance']; ?> SAR
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xs-12 col-lg-1">
            &nbsp;
        </div>
    </div>


    <div class="row">
        <div class="col-xs-12 col-lg-1">
            &nbsp;
        </div>

        <div class="col-lg-5 col-xs-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><a href="<?php echo base_url('admin/customers/zeroBalance'); ?>">Customers with 0 Balance</a></h4>
                </div>
                <div class="card-body">
                    <div class="card-block">
                        <div class="col-lg-5 col-xs-12" style="text-align: center;">
                            <i class="icon-user-times"></i>
                        </div>
                        <div class="col-lg-7 col-xs-12 val">
                            <?php echo $customers[0]['tot_balance_zero']; ?> Customer
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 col-xs-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><a href="<?php echo base_url('admin/customers/expiredCustomers'); ?>">Expired Customers</a></h4>
                </div>
                <div class="card-body">
                    <div class="card-block">
                        <div class="col-lg-5 col-xs-12" style="text-align: center;">
                            <i class="icon-hourglass-3"></i>
                        </div>
                        <div class="col-lg-7 col-xs-12 val">
                            <?php echo $customers[0]['tot_expired']; ?> Customer
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xs-12 col-lg-1">
            &nbsp;
        </div>
    </div>
</div>