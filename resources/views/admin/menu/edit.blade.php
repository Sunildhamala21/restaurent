
@extends('admin.layouts.app')
@section('style')
<style>
    .nestable .mega-menu-div {
        display: none;
    }

    .nestable2 .mega-menu-div {
        display: none;
    }

    .nestable2>ol>li>div.mega-menu-div {
        display: inherit;
    }
</style>
@endsection

@section('content')
    <div class="content-wrapper">

        <div class="fixed-breadcrumb">
            @include('admin.layouts.breadcrumb')
        </div>
    
        <!-- Content Header (Page header) -->
        <section class="content-header mb-3">
        <div class="container-fluid">
            <div class="row mb-2 p-2">
            <div class="col-sm-6">
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                </ol>
            </div>
            </div>
            <div class="col-sm-12">
                @include('admin.layouts._message')
            </div>
        </div>
        </section> 

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                <div class="col-md-12">
                <!--begin::Portlet-->
                        <div class="card card-primary card-outline card-outline-tabs">
                        <form class="kt-form" id="add-form-page" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="{{ $menu->id }}">
                                <div class="card-header">
                                    <div class="row mb-2 p-2">
                                        <div class="col-sm-6">
                                            <h3 class="card-title"><i class="nav-icon fas fa-file" style="color:burlywood"></i> Add Menu</h3>
                                        </div>
                                        <div class="col-sm-6">
                                            <ol class="float-sm-right">
                                                <a href="{{ url('admin/menu') }}" class="btn btn-primary btn-sm" style="font-size:13px;">Cancel</a>
                                                <button type="submit" class="btn btn-primary btn-sm">Publish</button>
                                            </ol>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        @include('admin.layouts._message')
                                    </div>
                                </div>
                                {{ csrf_field() }}

                                <div class="card-body">
                                    <div class="form-group row">
                                        <label for="name" class="col-lg-1 col-form-label">Name</label>
                                        <div class="col-lg-3">
                                            <input type="text" class="form-control" value="{{ $menu->name }}" name="name" placeholder="name">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <menu id="nestable-menu" class="float-sm-right">
                                                <button type="button" class="ml-2 btn-primary btn btn-bold btn-label-brand btn-square btn-sm pull-right" data-backdrop="static" data-toggle="modal" data-target="#kt_modal_4">Add Custom Link</button>
                                                
                                                <button class="btn btn-sm btn-primary btn-outline-brand btn-elevate btn-square" type="button" data-action="expand-all">Expand All
                                                    <i class="flaticon2-arrow-1"></i>
                                                </button>
                                                <button class="btn btn-sm btn-primary btn-outline-brand btn-elevate btn-square" type="button" data-action="collapse-all">Collapse All
                                                    <i class="flaticon2-size"></i>
                                                </button>
                                            </menu>
                                            
                                            <div class="cf nestable-lists">
                                                <div class="dd nestable" id="nestable">
                                                    <ol class="dd-list">
                                                        @if($pages)
                                                            <li class="dd-item" data-type="main" data-mega-menu="0" data-name="pages" data-id="1">
                                                                <div class="dd-handle">Pages</div>
                                                                <div class="mega-menu-div">
                                                                    <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                        <label class="checkbox checkbox-success" style="color:white;">
                                                                        <input class="mega-menu-checkbox" type="checkbox">
                                                                        <span></span>Mega Menu</label>
                                                                    </div>
                                                                </div>
                                                                <ol class="dd-list">
                                                                @foreach($pages as $page)
                                                                    <li class="dd-item" data-mega-menu="0" data-type="page" data-name="<?= $page->name; ?>" data-id="<?= $page->id; ?>">
                                                                        <div class="dd-handle">{{ $page->name }}</div>
                                                                        <div class="mega-menu-div">
                                                                            <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                                <label class="checkbox checkbox-success" style="color:white;">
                                                                                <input class="mega-menu-checkbox" type="checkbox">
                                                                                <span></span>Mega Menu</label>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                @endforeach
                                                                </ol>
                                                            </li>
                                                        @endif
                                                        @if($menuitems)
                                                            <li class="dd-item" data-type="main" data-mega-menu="0" data-name="menuitems" data-id="2">
                                                                <div class="dd-handle">Menu Items</div>
                                                                <div class="mega-menu-div">
                                                                    <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                        <label class="checkbox checkbox-success" style="color:white;">
                                                                        <input class="mega-menu-checkbox" type="checkbox">
                                                                        <span></span>Mega Menu</label>
                                                                    </div>
                                                                </div>
                                                                <ol class="dd-list">
                                                                @foreach($menuitems as $item)
                                                                    <li class="dd-item" data-mega-menu="0" data-type="menuitems" data-name="<?= $item->name; ?>" data-id="<?= $item->id; ?>">
                                                                        <div class="dd-handle">{{ $item->name }}</div>
                                                                        <div class="mega-menu-div">
                                                                            <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                                <label class="checkbox checkbox-success" style="color:white;">
                                                                                <input class="mega-menu-checkbox" type="checkbox">
                                                                                <span></span>Mega Menu</label>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                @endforeach
                                                                </ol>
                                                            </li>
                                                        @endif
                                                        @if($dining)
                                                            <li class="dd-item" data-type="main" data-mega-menu="0" data-name="dinings" data-id="3">
                                                                <div class="dd-handle">Dinings</div>
                                                                <div class="mega-menu-div">
                                                                    <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                        <label class="checkbox checkbox-success" style="color:white;">
                                                                        <input class="mega-menu-checkbox" type="checkbox">
                                                                        <span></span>Mega Menu</label>
                                                                    </div>
                                                                </div>
                                                                <ol class="dd-list">
                                                                @foreach($dining as $trip)
                                                                    <li class="dd-item" data-type="dining" data-mega-menu="0" data-name="<?= $trip->name; ?>" data-id="<?= $trip->id; ?>">
                                                                        <div class="dd-handle">{{ $trip->name }}</div>
                                                                        <div class="mega-menu-div">
                                                                            <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                                <label class="checkbox checkbox-success" style="color:white;">
                                                                                <input class="mega-menu-checkbox" type="checkbox">
                                                                                <span></span>Mega Menu</label>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                @endforeach
                                                                </ol>
                                                            </li>
                                                        @endif
                                                        @if($offer)
                                                            <li class="dd-item" data-type="main" data-mega-menu="0" data-name="offers" data-id="4">
                                                                <div class="dd-handle">Offers</div>
                                                                <div class="mega-menu-div">
                                                                    <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                        <label class="checkbox checkbox-success" style="color:white;">
                                                                        <input class="mega-menu-checkbox" type="checkbox">
                                                                        <span></span>Mega Menu</label>
                                                                    </div>
                                                                </div>
                                                                <ol class="dd-list">
                                                                @foreach($offer as $activity)
                                                                    <li class="dd-item" data-type="offer" data-mega-menu="0" data-name="<?= $activity->title; ?>" data-id="<?= $activity->id; ?>">
                                                                        <div class="dd-handle">{{ $activity->title }}</div>
                                                                        <div class="mega-menu-div">
                                                                            <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                                <label class="checkbox checkbox-success" style="color:white;">
                                                                                <input class="mega-menu-checkbox" type="checkbox">
                                                                                <span></span>Mega Menu</label>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                @endforeach
                                                                </ol>
                                                            </li>
                                                        @endif
                                                        @if($menucategory)
                                                            <li class="dd-item" data-type="main" data-mega-menu="0" data-name="menucategories" data-id="5">
                                                                <div class="dd-handle">Menu Categoies</div>
                                                                <div class="mega-menu-div">
                                                                    <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                        <label class="checkbox checkbox-success" style="color:white;">
                                                                        <input class="mega-menu-checkbox" type="checkbox">
                                                                        <span></span>Mega Menu</label>
                                                                    </div>
                                                                </div>
                                                                <ol class="dd-list">
                                                                @foreach($menucategory as $item)
                                                                    <li class="dd-item" data-type="menucategory" data-mega-menu="0" data-name="<?= $item->name; ?>" data-id="<?= $item->id; ?>">
                                                                        <div class="dd-handle">{{ $item->name }}</div>
                                                                        <div class="mega-menu-div">
                                                                            <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                                <label class="checkbox checkbox-success" style="color:white;">
                                                                                <input class="mega-menu-checkbox" type="checkbox">
                                                                                <span></span>Mega Menu</label>
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                @endforeach
                                                                </ol>
                                                            </li>
                                                        @endif
                                                        
                                                    </ol>
                                                </div>
                                                <div class="dd nestable2" id="nestable2">
                                                    <ol class="{{ (iterator_count($menu_items))?'dd-list': 'dd-empty' }}">
                                                        @if($menu_items)
                                                            @foreach($menu_items as $menu)
                                                            <li class="dd-item" data-link="{{ $menu->link }}" data-type="{{ $menu->type }}" data-name="{{ $menu->name }}" data-mega-menu="{{ $menu->mega_menu }}" data-id="<?php echo (($menu->menu_itemable_type == null)?1:$menu->menu_itemable_id);?>">
                                                                <div class="dd-handle">{{ $menu->name }}</div>
                                                                <div>
                                                                    <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">
                                                                        <label class="checkbox checkbox-success" style="color:white;">
                                                                        <input class="mega-menu-checkbox" {{ ($menu->mega_menu == 1 ? 'checked':'') }} type="checkbox">
                                                                        <span></span>Mega Menu</label>
                                                                    </div>
                                                                </div>
                                                                @if($menu->children)
                                                                @include('admin.menu.child-menu', ['children' => $menu->children()->orderBy('display_order', 'asc')->get()])
                                                                @endif
                                                            </li>
                                                            @endforeach
                                                        @endif
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="kt-portlet__foot">
                                    <div class="kt-form__actions">
                                        <button type="submit" class="btn btn-success">Publish</button>
                                        <button type="reset" class="btn btn-secondary">Cancel</button>
                                    </div>
                                </div> --}}
                                <!--end::Form-->
                        </div>
                        </form>
                        <!--end::Portlet-->
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="modal fade" id="kt_modal_4" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Custom Link</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <form class="kt-form" id="add-link-form">
              {{ csrf_field() }}
              <div class="modal-body">
                <div class="form-group">
                    <label for="recipient-name" class="form-control-label">Link Name</label>
                    <input type="text" name="name" required="required" class="form-control">
                </div>
                <div class="form-group">
                    <label for="recipient-url" class="form-control-label">URL</label>
                    <input type="text" name="link" required="required" class="form-control">
                </div>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Add Link</button>
              </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="{{ url('assets/js/jquery.nestable.js') }}"></script>
<script src="{{ url('assets/js/jquery.validate.min.js')}}"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

<script type="text/javascript">
$(function() {
    var updateOutput = function(e) {
        if ($(e.target).attr('type') == 'checkbox') {
            return;
        }

        var list = e.length ? e : $(e.target),
            output = list.data('output');
        if (window.JSON) {
            output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
        } else {
            output.val('JSON browser support required for this demo.');
        }
    };
    // activate Nestable for list 1
    $('#nestable').nestable({
            group: 1
        })
        .on('change', updateOutput);

    // activate Nestable for list 2
    $('#nestable2').nestable({
            group: 1
        })
        .on('change', updateOutput);

    $(document).on('click', '.mega-menu-checkbox', function (e) {
        // e.stopPropagation();
        let el = $(this);
        if (el.is(':checked')) {
            el.closest('.dd-item').data('mega-menu', 1);
        } else {
            el.closest('.dd-item').data('mega-menu', 0);
        }
    });

    // output initial serialised data
    updateOutput($('#nestable').data('output', $('#nestable-output')));
    updateOutput($('#nestable2').data('output', $('#nestable2-output')));

    $('#nestable-menu').on('click', function(e) {
        var target = $(e.target),
            action = target.data('action');
        if (action === 'expand-all') {
            $('.dd').nestable('expandAll');
        }
        if (action === 'collapse-all') {
            $('.dd').nestable('collapseAll');
        }
    });

    $("#add-form-page").validate({
        submitHandler: function(form, event) {
            event.preventDefault();
            var btn = $(form).find('button[type=submit]').attr('disabled', true).html('Publishing...');
            handleMenuEditForm(form);
        }
    });

    function handleMenuEditForm(form) {
        var form = $(form);
        var formData = new FormData(form[0]);
        formData.append('menu_items', window.JSON.stringify($('#nestable2').nestable('serialize')));

        $.ajax({
            url: "{{ url('admin/menu/update') }}",
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            async: false,
            success: function(res) {
                if (res.status === 1) {
                    location.href = '{{ url('admin/menu') }}';
                }
            }
        });
    }

    $("#add-link-form").validate({
        submitHandler: function(form, event) {
            event.preventDefault();
            // var btn = $(form).find('button[type=submit]').attr('disabled', true).html('Publishing...');
            handleLinkAddForm(form);
        }
    });

    function handleLinkAddForm(form) {
        var form = $(form);
        var formData = form.serializeArray();
        var ul = $("#nestable2>ol");

        var li = '<li class="dd-item" data-link="'+formData[2].value+'" data-type="custom" data-name="'+formData[1].value+'" data-id="0">\
                    <div class="dd-handle">'+formData[1].value+'</div>\
                    <div>\
                        <div class="checkbox-inline" style="position: absolute; top: 0px; right: 12px; padding-top: 6px;">\
                            <label class="checkbox checkbox-success" style="color:white;">\
                            <input class="mega-menu-checkbox" type="checkbox">\
                            <span></span>Mega Menu</label>\
                        </div>\
                    </div>\
                </li>';
        ul.append(li).removeClass('dd-empty').addClass('dd-list');
        $('#kt_modal_4').modal('hide');
        $("#add-link-form")[0].reset();
    }
});

</script>
@endsection
