<?php
//print_r($general['arr_transactions']);
//exit;
$arr_info = $general['arr_info'][0];
$arr_transactions = $general['arr_transactions'];
?>
<div class="col-xs-12 col-lg-12 info">
    <div class="row">
        <?php if (isset($general['error']) && $general['error'] != "") { ?>
            <div class="col-lg-2 col-xs-2">&nbsp;</div>
            <div class="col-lg-8 col-xs-8">
                <div class="alert alert-danger no-border" id="login_error">
                    <button type="button" class="close" data-dismiss="alert">
                        <span>×</span><span class="sr-only" lang="en">Close</span></button>
                    <span class="text-semibold" lang="en"><strong>Error!</strong> <?php echo $general['error']; ?></span>
                </div>
            </div>
            <div class="col-lg-2 col-xs-2">&nbsp;</div>
        <?php } ?>


        <div class="col-lg-6 col-xs-6">
            <div class="card">
                <div class="card-body collapse in">
                    <div class="card-block">
                        <div class="row">
                            <div class="col-lg-6 col-xs-6">
                                <label class="col-lg-12 col-xs-12"><i class="icon-user4"></i>Name</label>
                                <span class="col-lg-12 col-xs-12"><?php echo $arr_info['name'] ?></span>
                            </div>
                            <div class="col-lg-6 col-xs-6">
                                <label class="col-lg-12 col-xs-12"><i class="icon-credit-card2"></i>Membership No.</label>
                                <span class="col-lg-12 col-xs-12">
                                    <?php echo $arr_info['member_nu'] > 0 ? $arr_info['member_nu'] : "---"; ?>
                                </span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 col-xs-6">
                                <label class="col-lg-12 col-xs-12"><i class="icon-email2"></i>Email</label>
                                <span class="col-lg-12 col-xs-12"><?php echo $arr_info['email'] ?></span>
                            </div>
                            <div class="col-lg-6 col-xs-6">
                                <label class="col-lg-12 col-xs-12"><i class="icon-coffee2"></i>Foodex No.</label>
                                <span class="col-lg-12 col-xs-12"><?php echo $arr_info['hid'] ?></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 col-xs-6">
                                <label class="col-lg-12 col-xs-12"><i class="icon-phone2"></i>Phone No.</label>
                                <span class="col-lg-12 col-xs-12"><?php echo $arr_info['phone'] ?></span>
                            </div>
                            <div class="col-lg-6 col-xs-6">
                                <label class="col-lg-12 col-xs-12"><i class="icon-android-time"></i>Expiration Date</label>
                                <span class="col-lg-12 col-xs-12">
                                    <?php echo $arr_info['is_active'] == 1 ? $arr_info['expiry_date'] : "---"; ?>
                                </span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 col-xs-6" style="float:right">
                                <label class="col-lg-12 col-xs-12"><i class="icon-credit-card2"></i>Balance</label>
                                <span class="col-lg-12 col-xs-12"><?php echo $arr_info['balance']; ?> SAR</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
<!--        <div class="col-lg-6 col-xs-6">
            <div class="row">
                <div class="col-lg-6 col-xs-6">
                    &nbsp;
                </div>
                <div class="col-lg-6 col-xs-6">
                    <div class="row info-action">
                        <div class="col-lg-12 col-xs-12">
                            <a href="#" class="btn btn-outline-primary btn-block" data-toggle="modal" data-target="#CustomerbounceInDown"><i class="icon-refresh2"></i> Sync</a>
                        </div>
                    </div>
                    <div class="row info-action">
                        <div class="col-lg-12 col-xs-12">
                            <a href="#" class="btn btn-outline-primary btn-block" data-toggle="modal" data-target="#AddFundbounceInDown"><i class="icon-plus3"></i> Add Fund</a>
                        </div>
                    </div>
                    <div class="row info-action">
                        <div class="col-lg-12 col-xs-12">
                            <a href="#" class="btn btn-outline-primary btn-block" data-toggle="modal" data-target="#SubFundbounceInDown"><i class="icon-minus"></i> Subtract Fund</a>
                        </div>
                    </div>
                    <div class="row info-action">
                        <div class="col-lg-12 col-xs-12">
                            <?php
                            if ($arr_info['is_active'] == 1) {        //active
                                ?>
                                <a href="#" class="btn btn-danger btn-block" data-toggle="modal" data-target="#DeactivatebounceInDown"><i class="icon-power-off"></i> Deactivate Membership</a>
                                <?php
                            } else {      //not active
                                ?>
                                <a href="#" class="btn btn-outline-primary btn-block" data-toggle="modal" data-target="#ActivatebounceInDown"><i class="icon-check"></i> Activate Membership</a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
    </div>
</div>

<div class="col-xs-12 col-lg-12 dashboard customer-trans">
    <div class="row">
        <div class="card">
            <div class="card-header no-border-bottom">
                <h4 class="card-title" style="text-align:left;font-weight:bold">Transactions</h4>
                <a class="heading-elements-toggle"><i class="icon-ellipsis font-medium-3"></i></a>
                <div class="heading-elements">
                </div>
            </div>
            <div class="card-body collapse in">
                <div class="card-block">
                    <table id="example" cellpadding="0" cellspacing="0" border="0" width="100%" class="table table-hover"><!-- class="table table-bordered table-hover datatable-highlight">-->
                        <thead>
                        <tr>
                            <th>Transaction No.</th>
                            <th>Order No.</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Balance</th>
                            <th>By</th>
                            <th>Total</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        if (count($arr_transactions) > 0) {
                            foreach ($arr_transactions as $transaction) {
                                ?>
                                <tr>
                                    <td><?php echo $transaction['id']; ?></td>
                                    <td><?php echo $transaction['order_hid']; ?></td>
                                    <td><?php echo $transaction['business_date']; ?></td>
                                    <td style="text-align:center">
                                        <?php
                                        $arr_types = array(1 => "Dine in", 2 => "Take Away", 3 => "Pickup", 4 => "Delivery", 5 => "Drive Thru", 6 => "Add Fund", 7 => "Subtract Fund");

                                        echo $arr_types[$transaction['type']];
                                        if ($transaction['type'] == 7) {
                                            ?>
                                            <i class='icon-exclamation-circle showReason' id="i<?php echo $transaction['id']; ?>" data-toggle="modal" data-target="#ShowSubReasonbounceInDown"></i>
                                            <span id="subReasonHTMLi<?php echo $transaction['id']; ?>" style="display:none"><?php echo $transaction['subtract_reason'] ?></span>
                                            <?php
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php $transaction['type'] == 7 ? $color = 'color:red' : $color = '' ?>
                                        <span style="<?php echo $color; ?>"><?php echo $transaction['final_price']; ?></span> SAR
<!--                                        --><?php //echo $transaction['final_price']; ?><!-- SAR-->
                                    </td>
                                    <td>
                                        <?php
                                        if ($transaction['source'] == 10) {
                                            echo $this->db->get_where('admins', array('id' => $transaction['created_by']))->row()->username;
                                        } else {
                                            echo 'Foodex';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo $transaction['total_balance']; ?> SAR
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <script>
            $(document).ready(function () {
                $('#example').dataTable({
                    "bProcessing": true,
                    "iDisplayLength": 10,
                    "aLengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
                    "aaSorting": [[0, "asc"]],
                    "bFilter": true,
                    "aoColumns": [
                        {"bVisible": true, "bSearchable": true, "bSortable": true},
                        {"bVisible": true, "bSearchable": true, "bSortable": true},
                        {"bVisible": true, "bSearchable": true, "bSortable": true},
                        {"bVisible": true, "bSearchable": true, "bSortable": true},
                        {"bVisible": true, "bSearchable": true, "bSortable": true},
                        {"bVisible": true, "bSearchable": true, "bSortable": true},
                        {"bVisible": true, "bSearchable": true, "bSortable": true}
                    ]
                })/*.fnSetFilteringDelay(700)*/;
            });
        </script>
    </div>
</div>


<!-- Sync --->
<div class="modal animated bounceInDown text-xs-left" id="CustomerbounceInDown" tabindex="-1" role="dialog" aria-labelledby="myModalLabel47" aria-hidden="true">
    <div class="modal-dialog popup" role="document" id="syncCustomerPopup">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Syncing Customer Orders</h4>
            </div>
            <div class="card-body">
                <div class="card-block">
                    <div id="syncingDiv" style="display:none">
                        <img src="<?php echo base_url(); ?>application/assets/images/loading-icon.gif">
                    </div>
                    <div id="syncingDone" style="display:none">
                        <i class="icon-ios-checkmark-outline"></i>
                    </div>


                    <button type="button" class="btn btn-outline-primary" id="startCustomerSync">Start Sync</button>
                    <button type="button" class="btn btn-warning" data-dismiss="modal">Cancel</button>

                    <script>
                        $(document).ready(function ($) {
                            $("#startCustomerSync").click(function () {
                                startCustomerSync();
                            });
                        });

                        function startCustomerSync() {
                            $("#syncCustomerPopup #syncingDiv").show();
                            $("#syncCustomerPopup .btn").hide();
                            jQuery.ajax(
                                {
                                    url: "<?php echo base_url('admin/Sync/syncCustomerOrders/' . $arr_info['hid']); ?>",
                                    success: function (result) {
                                        $("#syncCustomerPopup #syncingDone").show();
                                        $("#syncCustomerPopup #syncingDiv").hide();
                                        location.reload();
                                        return false;
                                    }
                                });
                            return false;
                        }
                    </script>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- -->


<!-- Add Fund-->
<div class="modal animated bounceInDown text-xs-left" id="AddFundbounceInDown" tabindex="-1" role="dialog" aria-labelledby="myModalLabel47" aria-hidden="true">
    <div class="modal-dialog popup" role="document" id="AddFundPopup">
        <div class="card">
            <div class="card-body">
                <div class="card-block">
                    <div>
                        <label>How much do you want to add ?</label>
                    </div>
                    <div class="row AcExpiry">
                        <div class="col-xs-12 col-lg-12">
                            <div class="col-xs-3 col-lg-3">&nbsp;</div>
                            <div class="col-xs-6 col-lg-6">
                                <script>
                                    $(document).ready(function ($) {
                                        $("#addFundButton").click(function () {
                                            var addFundVal = $("#AddFundVal").val();
                                            if (addFundVal != '') {
                                                if (isNaN(addFundVal)) {         //if not integer
                                                    alert('Fund Amount not in true syntax');
                                                    return false;
                                                }
                                                window.location.href = '<?php echo base_url("admin/Transactions/addFund/" . $arr_info['id']) ?>/' + addFundVal;
                                            } else {
                                                alert('You must insert the fund amount');
                                            }
                                            return false;
                                        });

                                    });
                                </script>
                                <div class="input-group">
                                    <input type='text' class="form-control" id="AddFundVal"/>
                                    <span class="input-group-addon">SAR</span>
                                </div>
                            </div>
                            <div class="col-xs-3 col-lg-3">&nbsp;</div>
                        </div>
                    </div>
                    <div class="actionsBtns">
                        <div class="deactivate-link">
                            <a href="#" class="btn btn-primary" id="addFundButton">Add</a>
                        </div>
                        <div class="cancel-link">
                            <a href="#" data-dismiss="modal">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  -->

<!-- Subtract Fund-->
<div class="modal animated bounceInDown text-xs-left" id="SubFundbounceInDown" tabindex="-1" role="dialog" aria-labelledby="myModalLabel47" aria-hidden="true">
    <div class="modal-dialog popup" role="document" id="SubFundPopup">
        <div class="card">
            <div class="card-body">
                <div class="card-block">
                    <div>
                        <label>How much do you want to subtract ?</label>
                    </div>
                    <div class="row AcExpiry">
                        <div class="col-xs-12 col-lg-12">
                            <div class="col-xs-3 col-lg-3">&nbsp;</div>
                            <div class="col-xs-6 col-lg-6">
                                <script>
                                    $(document).ready(function ($) {
                                        $("#subFundButton").click(function () {
                                            var subFundVal = $("#SubFundVal").val();
                                            var subReason = $("#SubReason").val();
                                            if (subFundVal != '') {
                                                if (isNaN(subFundVal)) {         //if not integer
                                                    alert('Subtract Amount not in true syntax');
                                                    return false;
                                                }
                                                if (subReason == '') {         //if not integer
                                                    alert('Subtract reason not found');
                                                    return false;
                                                }
                                                window.location.href = '<?php echo base_url("admin/Transactions/subtractFund/" . $arr_info['id']) ?>/' + subFundVal + '/' + subReason;
                                            } else {
                                                alert('You must insert the fund amount');
                                            }
                                            return false;
                                        });

                                    });
                                </script>
                                <div class="input-group">
                                    <input type='text' class="form-control" id="SubFundVal"/>
                                    <span class="input-group-addon">SAR</span>
                                </div>
                                <div class="input-group sub-reason">
                                    <input type='text' class="form-control" id="SubReason" placeholder="Reason for subtract"/>
                                </div>
                            </div>
                            <div class="col-xs-3 col-lg-3">&nbsp;</div>
                        </div>
                    </div>
                    <div class="actionsBtns">
                        <div class="deactivate-link">
                            <a href="#" class="btn btn-primary" id="subFundButton">Subtract</a>
                        </div>
                        <div class="cancel-link">
                            <a href="#" data-dismiss="modal">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  -->

<!-- Show Subtract Reason-->
<div class="modal animated bounceInDown text-xs-left" id="ShowSubReasonbounceInDown" tabindex="-1" role="dialog" aria-labelledby="myModalLabel47" aria-hidden="true">
    <div class="modal-dialog popup" role="document" id="ShowSubReasonPopup">
        <div class="card">
            <div class="card-body">
                <div class="card-block">
                    <div>
                        <label>Subtract Reason</label>
                    </div>
                    <div class="row AcExpiry">
                        <div class="col-xs-12 col-lg-12">
                            <div class="col-xs-3 col-lg-3">&nbsp;</div>
                            <div class="col-xs-6 col-lg-6">
                                <script>
                                    $(document).ready(function ($) {
                                        $(".showReason").click(function () {
                                            var tranID = this.id;
                                            var reason = $("#subReasonHTML" + tranID).html();
                                            $("#reasonView").html(reason);
                                        });

                                    });
                                </script>

                                <span id="reasonView"></span>
                            </div>
                            <div class="col-xs-3 col-lg-3">&nbsp;</div>
                        </div>
                    </div>
                    <div class="actionsBtns">
                        <div class="cancel-link">
                            <a href="#" data-dismiss="modal">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  -->

<!-- Activate-->
<div class="modal animated bounceInDown text-xs-left" id="ActivatebounceInDown" tabindex="-1" role="dialog" aria-labelledby="myModalLabel47" aria-hidden="true">
    <div class="modal-dialog popup" role="document" id="syncCustomerPopup">
        <div class="card">
            <div class="card-body">
                <div class="card-block">
                    <div>
                        <label>Set the member number & expiry date to active </label>
                    </div>
                    <div class="row AcExpiry">
                        <div class="col-xs-12 col-lg-12">
                            <script>
                                $(document).ready(function ($) {
                                    $("#expirydate").pickadate({
                                        format: "yyyy-mm-dd",
                                        controls: false,
                                        clear: false,
                                        today: false,
                                        close: 'Close'
                                    });
                                    $("#actvButton").click(function () {
                                        var member_nu = $("#member-nu").val();
                                        var expiry_date = $("#expirydate").val();
                                        if (member_nu == '') {
                                            alert('Member number not found');
                                            return false;
                                        }
                                        if (expiry_date == '') {
                                            alert('You must choose the expiry date');
                                            return false;

                                        }
                                        window.location.href = '<?php echo base_url("admin/Customers/activate/" . $arr_info['id']) ?>/' + member_nu + '/' + expiry_date;
                                    });
                                });
                            </script>

                            <div class="col-xs-3 col-lg-3">&nbsp;</div>
                            <div class="col-xs-6 col-lg-6">
                                <div class="input-group memberNu">
                                    <input type='text' class="form-control" id="member-nu" placeholder="Member Number" value="<?php echo $arr_info['member_nu'] > 0 ? $arr_info['member_nu'] : ""; ?>"/>
                                </div>
                                <div class="input-group">
                                    <input type='text' class="form-control pickadate" id="expirydate" placeholder="Expiry Date"/>
                                    <span class="input-group-addon"><span class="icon-calendar5"></span></span>
                                </div>
                            </div>
                            <div class="col-xs-3 col-lg-3">&nbsp;</div>
                        </div>
                    </div>
                    <div class="actionsBtns">
                        <div class="deactivate-link">
                            <a href="#" class="btn btn-primary" id="actvButton">Activate</a>
                        </div>
                        <div class="cancel-link">
                            <a href="#" data-dismiss="modal">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  -->


<!-- Deactivate-->
<div class="modal animated bounceInDown text-xs-left" id="DeactivatebounceInDown" tabindex="-1" role="dialog" aria-labelledby="myModalLabel47" aria-hidden="true">
    <div class="modal-dialog popup" role="document" id="syncCustomerPopup">
        <div class="card">
            <div class="card-body">
                <div class="card-block">
                    <div>
                        <label>Are you sure you want to deactivate ?</label>
                    </div>
                    <div class="DeInfo">
                        <span><?php echo $arr_info['name'] ?></span>
                        <span><?php echo $arr_info['hid'] ?></span>
                    </div>
                    <div class="actionsBtns">
                        <div class="deactivate-link">
                            <a href="<?php echo base_url('admin/Customers/deactivate/' . $arr_info['id']); ?>" class="btn btn-danger">Deactivate</a>
                        </div>
                        <div class="cancel-link">
                            <a href="" data-dismiss="modal">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  -->