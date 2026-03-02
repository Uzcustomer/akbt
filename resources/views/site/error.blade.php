@extends('layouts.site')

@section('template_title')
    {{ __('AKBT') }}
@endsection

@section('content')
    <!-- ====== MAIN CONTENT ====== -->
    <div class="page-header border-bottom mb-8">
        <div class="container">
            <div class="d-md-flex justify-content-between align-items-center py-4">
                <h1 class="page-title font-size-3 font-weight-medium m-0 text-lh-lg"><a href="https://unilibrary.uz/"
                                                                                        target="_blank">{{ __('Unilibrary') }}</a>.
                    Platformasi bazasi bilan aloqa yo‘q </h1>
                <nav class="woocommerce-breadcrumb font-size-2">
                    <a href="/" class="h-primary">{{ __('Home') }}</a>
                    <span class="breadcrumb-separator mx-1"><i
                            class="fas fa-angle-right"></i></span>{{ __('Unilibrary') }}
                </nav>
            </div>
        </div>
    </div>

    <div class="site-content space-bottom-3" id="content">
        <div class="container">
            <div class="row">
                <div id="primary" class="content-area order-2 text-center">
                    <h1><a href="https://unilibrary.uz/"
                           target="_blank">{{ __('Unilibrary') }}</a>.
                        Platformasi bazasi bilan aloqa yo‘q </h1>
                </div>
            </div>
        </div>
    </div>
    <!-- ====== END MAIN CONTENT ====== -->

@endsection
