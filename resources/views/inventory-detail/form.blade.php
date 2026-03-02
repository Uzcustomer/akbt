<div class="box box-info padding-1">
    <div class="box-body">
        
        <div class="form-group">
            {{ Form::label('isActive') }}
            {{ Form::text('isActive', $inventoryDetail->isActive, ['class' => 'form-control' . ($errors->has('isActive') ? ' is-invalid' : ''), 'placeholder' => 'Isactive']) }}
            {!! $errors->first('isActive', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('inventory_session_id') }}
            {{ Form::text('inventory_session_id', $inventoryDetail->inventory_session_id, ['class' => 'form-control' . ($errors->has('inventory_session_id') ? ' is-invalid' : ''), 'placeholder' => 'Inventory Session Id']) }}
            {!! $errors->first('inventory_session_id', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('book_inventar_id') }}
            {{ Form::text('book_inventar_id', $inventoryDetail->book_inventar_id, ['class' => 'form-control' . ($errors->has('book_inventar_id') ? ' is-invalid' : ''), 'placeholder' => 'Book Inventar Id']) }}
            {!! $errors->first('book_inventar_id', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('branch_id') }}
            {{ Form::text('branch_id', $inventoryDetail->branch_id, ['class' => 'form-control' . ($errors->has('branch_id') ? ' is-invalid' : ''), 'placeholder' => 'Branch Id']) }}
            {!! $errors->first('branch_id', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('department_id') }}
            {{ Form::text('department_id', $inventoryDetail->department_id, ['class' => 'form-control' . ($errors->has('department_id') ? ' is-invalid' : ''), 'placeholder' => 'Department Id']) }}
            {!! $errors->first('department_id', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('is_correct_place') }}
            {{ Form::text('is_correct_place', $inventoryDetail->is_correct_place, ['class' => 'form-control' . ($errors->has('is_correct_place') ? ' is-invalid' : ''), 'placeholder' => 'Is Correct Place']) }}
            {!! $errors->first('is_correct_place', '<div class="invalid-feedback">:message</div>') !!}
        </div>

    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
    </div>
</div>
