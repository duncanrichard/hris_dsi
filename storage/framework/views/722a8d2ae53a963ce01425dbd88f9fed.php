<?php
    $plan = Utility::getChatGPTSettings();
?>

<?php echo e(Form::model($transfer, ['route' => ['transfer.update', $transfer->id], 'method' => 'PUT'])); ?>

<div class="modal-body">

    <?php if($plan->enable_chatgpt == 'on'): ?>
    <div class="card-footer text-end">
        <a href="#" class="btn btn-sm btn-primary" data-size="medium" data-ajax-popup-over="true"
            data-url="<?php echo e(route('generate', ['transfer'])); ?>" data-bs-toggle="tooltip" data-bs-placement="top"
            title="<?php echo e(__('Generate')); ?>" data-title="<?php echo e(__('Generate Content With AI')); ?>">
            <i class="fas fa-robot"></i><?php echo e(__(' Generate With AI')); ?>

        </a>
    </div>
    <?php endif; ?>

    <div class="row">
        <div class="form-group col-lg-6 col-md-6">
            <?php echo e(Form::label('branch_id', __('Branch'), ['class' => 'col-form-label'])); ?>

            <?php echo e(Form::select('branch_id', $branches, null, ['class' => 'form-control select2', 'required' => 'required', 'id' => 'branch_id'])); ?>

        </div>
        <div class="form-group col-lg-6 col-md-6">
            <?php echo e(Form::label('department_id', __('Department'), ['class' => 'col-form-label'])); ?>

            <?php echo e(Form::select('department_id', $departments, null, ['class' => 'form-control select2', 'required' => 'required', 'id' => 'department_id'])); ?>

        </div>
        <div class="form-group col-lg-6 col-md-6 ">
            <?php echo e(Form::label('employee_id', __('Employee'), ['class' => 'col-form-label'])); ?>

            <div class="employee_div">
                <?php echo e(Form::select('employee_id', $employees, null, ['class' => 'form-control select2 employee_id', 'required' => 'required'])); ?>

            </div>
        </div>
        <div class="form-group col-lg-6 col-md-6">
            <?php echo e(Form::label('transfer_date', __('Transfer Date'), ['class' => 'col-form-label'])); ?>

            <?php echo e(Form::text('transfer_date', null, ['class' => 'form-control d_week', 'autocomplete' => 'off', 'required' => 'required'])); ?>

        </div>
        <div class="form-group col-lg-12">
            <?php echo e(Form::label('description', __('Description'), ['class' => 'col-form-label'])); ?>

            <?php echo e(Form::textarea('description', null, ['class' => 'form-control', 'placeholder' => __('Enter Description'), 'rows' => '3', 'required' => 'required'])); ?>

        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="Cancel" class="btn btn-light" data-bs-dismiss="modal">
    <input type="submit" value="<?php echo e(__('Update')); ?>" class="btn btn-primary">
</div>

<?php echo e(Form::close()); ?>


<script type="text/javascript">
    function getDesignation(did) {

        $.ajax({
            url: '<?php echo e(route('monthly.getemployee')); ?>',
            type: 'POST',
            data: {
                "department_id": did,
                "_token": "<?php echo e(csrf_token()); ?>",
            },
            success: function(data) {
                $('.employee_id').empty();
                var emp_selct = ` <select class="form-control  designation_id select2" name="designation_id" id="choices-multiple"
                                        placeholder="Select Designation" >
                                        </select>`;
                $('.employee_div').html(emp_selct);
                $('.employee_id').append('<option value=""><?php echo e(__('Select Employee')); ?></option>');
                $.each(data, function(key, value) {
                    var select = '';
                    if (key == '<?php echo e($transfer->employee_id); ?>') {
                        select = 'selected';
                    }

                    $('.employee_id').append('<option value="' + key + '"  ' + select + '>' +
                        value + '</option>');
                });
                new Choices('#choices-multiple', {
                    removeItemButton: true,
                });
            }
        });
    }

    function getdepartment(bid) {

        $.ajax({
            url: '<?php echo e(route('employee.getdepartment')); ?>',
            type: 'POST',
            data: {
                "branch_id": bid,
                "_token": "<?php echo e(csrf_token()); ?>",
            },
            success: function(data) {
                $('#department_id').empty();
                var emp_selct = ` <select class="form-control department_id select2" name="department_id" id="choices-multiple"
                                        placeholder="Select Department" >
                                        </select>`;
                $('.department_div').html(emp_selct);
                $('.department_id').append('<option value=""><?php echo e(__('Select Department')); ?></option>');
                $.each(data, function(key, value) {
                    var select = '';
                    if (key == '<?php echo e($transfer->department_id); ?>') {
                        select = 'selected';
                    }

                    $('.department_id').append('<option value="' + key + '"  ' + select + '>' +
                        value + '</option>');
                });
                new Choices('#choices-multiple', {
                    removeItemButton: true,
                });
            }
        });
    }

    $(document).ready(function() {
        var d_id = $('#department_id').val();
        var designation_id = '<?php echo e($transfer->employee_id); ?>';
        getDesignation(d_id);
    });

    $(document).on('change', 'select[name=department_id]', function() {
        var department_id = $(this).val();
        getDesignation(department_id);
    });

    $(document).ready(function() {
        var b_id = $('#branch_id').val();
        var department_id = '<?php echo e($transfer->department_id); ?>';
        getdepartment(b_id);
    });

    $(document).on('change', 'select[name=branch_id]', function() {
        var branch_id = $(this).val();
        getdepartment(branch_id);
    });
</script>
<?php /**PATH /Applications/MAMP/htdocs/erpgo/resources/views/transfer/edit.blade.php ENDPATH**/ ?>