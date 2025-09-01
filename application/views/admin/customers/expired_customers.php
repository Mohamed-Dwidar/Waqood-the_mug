<?php
//print_r($general['tableArray']);
//exit
?>
<div class="col-xs-12 col-lg-12 dashboard">
    <div class="row">
        <div class="card">
            <div class="card-header no-border-bottom">
                <!--                <h4 class="card-title">Users</h4>-->
                <a class="heading-elements-toggle"><i class="icon-ellipsis font-medium-3"></i></a>
                <div class="heading-elements">
                </div>
            </div>
            <div class="card-body collapse in">
                <div class="card-block">
<!--                    <input type="text" id="myInputTextField">-->

                    <table id="example" cellpadding="0" cellspacing="0" border="0" width="100%" class="table table-hover"><!-- class="table table-bordered table-hover datatable-highlight">-->
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Foodex No.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone No.</th>
                            <th>Balance</th>
                            <th>Expiration Date</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>


            $(document).ready(function () {
                $('#example').dataTable({
                    "bProcessing": true,
                    "bServerSide": true,
                    "bStateSave": true,
                    "sServerMethod": "GET",
                    "sAjaxSource": "<?php echo base_url()?>admin/customers/list_expiredCustomers",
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
                // oTable = $('#example').DataTable();   //pay attention to capital D, which is mandatory to retrieve "api" datatables' object, as @Lionel said
                // $('#myInputTextField').keyup(function(){
                //     oTable.search($(this).val()).draw() ;
                // })
            });
        </script>
    </div>
</div>