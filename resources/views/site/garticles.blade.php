@extends('layouts.site')

@section('template_title')
    {{ __('AKBT') }}
@endsection

@section('content')
    <!-- ====== MAIN CONTENT ====== -->
    <div class="page-header border-bottom mb-8">
        <div class="container">
            <div class="d-md-flex justify-content-between align-items-center py-4">
                <h1 class="page-title font-size-3 font-weight-medium m-0 text-lh-lg">{{ __('Gazeta Articles') }}</h1>
                <nav class="woocommerce-breadcrumb font-size-2">
                    <a href="/" class="h-primary">{{ __('Home') }}</a>
                    <span class="breadcrumb-separator mx-1"><i
                            class="fas fa-angle-right"></i></span>{{ __('Gazeta Articles') }}
                </nav>
            </div>
        </div>
    </div>
    <div class="site-content space-bottom-3" id="content">
        <div class="container">
            <div class="row">
                <div class="content-area order-2">
                    <div
                        class="shop-control-bar d-lg-flex justify-content-between align-items-center mb-5 text-center text-md-left">
                        <div class="shop-control-bar__left mb-4 m-lg-0">
                            <p class="woocommerce-result-count m-0"> {{__("Total")}}:
                                <b>{{number_format($scientificPublications->total(), 0, ',', ' ')}} </b> {{__("ta maqola")}}
                            </p>
                        </div>
                        <div class="shop-control-bar__right d-md-flex align-items-center">
                            <ul class="nav nav-tab ml-lg-4 justify-content-center justify-content-md-start ml-md-auto"
                                id="pills-tab" role="tablist">
                                <li class="nav-item border">
                                    <a class="nav-link p-0 height-38 width-38 justify-content-center d-flex align-items-center active"
                                       id="pills-one-example1-tab" data-toggle="pill" href="#pills-one-example1"
                                       role="tab"
                                       aria-controls="pills-one-example1" aria-selected="true">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink"
                                             width="17px" height="17px">
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M-0.000,0.000 L3.000,0.000 L3.000,3.000 L-0.000,3.000 L-0.000,0.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M7.000,0.000 L10.000,0.000 L10.000,3.000 L7.000,3.000 L7.000,0.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M14.000,0.000 L17.000,0.000 L17.000,3.000 L14.000,3.000 L14.000,0.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M-0.000,7.000 L3.000,7.000 L3.000,10.000 L-0.000,10.000 L-0.000,7.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M7.000,7.000 L10.000,7.000 L10.000,10.000 L7.000,10.000 L7.000,7.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M14.000,7.000 L17.000,7.000 L17.000,10.000 L14.000,10.000 L14.000,7.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M-0.000,14.000 L3.000,14.000 L3.000,17.000 L-0.000,17.000 L-0.000,14.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M7.000,14.000 L10.000,14.000 L10.000,17.000 L7.000,17.000 L7.000,14.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M14.000,14.000 L17.000,14.000 L17.000,17.000 L14.000,17.000 L14.000,14.000 Z"/>
                                        </svg>
                                    </a>
                                </li>
                                <li class="nav-item border">
                                    <a class="nav-link p-0 height-38 width-38 justify-content-center d-flex align-items-center"
                                       id="pills-two-example1-tab" data-toggle="pill" href="#pills-two-example1"
                                       role="tab"
                                       aria-controls="pills-two-example1" aria-selected="false">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             xmlns:xlink="http://www.w3.org/1999/xlink"
                                             width="23px" height="17px">
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M-0.000,0.000 L3.000,0.000 L3.000,3.000 L-0.000,3.000 L-0.000,0.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M7.000,0.000 L23.000,0.000 L23.000,3.000 L7.000,3.000 L7.000,0.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M-0.000,7.000 L3.000,7.000 L3.000,10.000 L-0.000,10.000 L-0.000,7.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M7.000,7.000 L23.000,7.000 L23.000,10.000 L7.000,10.000 L7.000,7.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M-0.000,14.000 L3.000,14.000 L3.000,17.000 L-0.000,17.000 L-0.000,14.000 Z"/>
                                            <path fill-rule="evenodd" fill="rgb(25, 17, 11)"
                                                  d="M7.000,14.000 L23.000,14.000 L23.000,17.000 L7.000,17.000 L7.000,14.000 Z"/>
                                        </svg>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>


                    <!-- Tab Content -->
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-one-example1" role="tabpanel"
                             aria-labelledby="pills-one-example1-tab">
                            <!-- Mockup Block -->
                            <ul
                                class="products list-unstyled row no-gutters row-cols-2 row-cols-lg-3 row-cols-wd-4 border-top border-left mb-6">

                                @foreach ($scientificPublications as $k => $journal)
                                    <li class="product col">
                                        <div class="product__inner overflow-hidden p-3 p-md-4d875">
                                            <div
                                                class="woocommerce-LoopProduct-link woocommerce-loop-product__link d-block position-relative">
                                                <div class="woocommerce-loop-product__thumbnail">
                                                    <a href="{{ url(app()->getLocale() . '/gazeta/' . $journal->slug) }}"
                                                       title="{{ $journal->title }}" class="d-block">
                                                        @if ($journal->image_path)
                                                            <img
                                                                src="/storage/scientificPublications/photo/{{ $journal->image_path }}"
                                                                class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid"
                                                                alt="{{ $journal->title }}"
                                                                title="{{ $journal->title }}">
                                                        @else
                                                            <img src="/book_no_photo.jpg"
                                                                 class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid"
                                                                 alt="{{ $journal->title }}"
                                                                 title="{{ $journal->title }}">
                                                        @endif
                                                    </a>
                                                </div>
                                                <div class="woocommerce-loop-product__body product__body pt-3 bg-white">
                                                    <div class="text-uppercase font-size-1 mb-1 text-truncate"><a
                                                            href="{{ url(app()->getLocale() . '/gazeta/' . $journal->slug) }}"
                                                            title="{{ $journal->slug }}">{{ $journal->sub_title }}</a>
                                                    </div>
                                                    <h2
                                                        class="woocommerce-loop-product__title product__title h6 text-lh-md mb-1 text-height-2 crop-text-2 h-dark">
                                                        <a href="{{ url(app()->getLocale() . '/gazeta/' . $journal->slug) }}"
                                                           title="{{ $journal->title }}">{{ $journal->title }}</a>
                                                    </h2>
                                                    <div class="font-size-2  mb-1 text-truncate">
                                                        {{ $journal->authors }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                            <!-- End Mockup Block -->
                        </div>
                        <div class="tab-pane fade" id="pills-two-example1" role="tabpanel"
                             aria-labelledby="pills-two-example1-tab">
                            <!-- Mockup Block -->
                            <ul class="products list-unstyled mb-6">
                                @foreach ($scientificPublications as $k => $journal)
                                    <li class="product product__list">
                                        <div class="product__inner overflow-hidden p-3 p-md-4d875">
                                            <div
                                                class="woocommerce-LoopProduct-link woocommerce-loop-product__link row position-relative">
                                                <div
                                                    class="col-md-auto woocommerce-loop-product__thumbnail mb-md-0">
                                                    <a href="{{ url(app()->getLocale() . '/gazeta/' . $journal->slug) }}"
                                                       title="{{ $journal->title }}" class="d-block">
                                                        @if ($journal->image_path)
                                                            <img
                                                                src="/storage/scientificPublications/photo/{{ $journal->image_path }}"
                                                                class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid"
                                                                width="500"
                                                                height="600"
                                                                alt="{{ $journal->title }}"
                                                                title="{{ $journal->title }}">
                                                        @else
                                                            <img src="/book_no_photo.jpg"
                                                                 class="img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid"
                                                                 alt="{{ $journal->title }}"
                                                                 width="600"
                                                                 height="600"
                                                                 title="{{ $journal->title }}">
                                                        @endif
                                                    </a>
                                                </div>
                                                <div
                                                    class="col-md woocommerce-loop-product__body product__body pt-3 bg-white mb-3 mb-md-0">
                                                    <div class="text-uppercase font-size-1 mb-1 text-truncate">

                                                        <p class="font-size-2 mb-2 crop-text-2">{{Str::limit($journal->description, 300)}}</p>
                                                        <div
                                                            class="price d-flex align-items-center font-weight-medium font-size-3">
                                                            <span class="woocommerce-Price-amount amount"><span
                                                                    class="woocommerce-Price-currencySymbol">
                                                                    <div class="form-group">
                            <strong>{{ __('gazeta sub_title') }}:</strong>
                            {{ $journal->sub_title }}
                        </div>
                        <div class="form-group">
                            <strong>{{ __('Article Title') }}:</strong>
                            {{ $journal->title }}
                        </div>
                        <div class="form-group">
                            <strong>{{ __('Authors') }}:</strong>
                            {{ $journal->authors }}
                        </div>

                        <div class="form-group">
                            <strong>{{ __('Keywords') }}:</strong>
                            {{ $journal->keywords }}
                        </div>
                                                                </span></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-auto d-flex align-items-center">

                                                    </div>
                                                </div>
                                            </div>
                                    </li>
                                @endforeach
                            </ul>
                            <!-- End Mockup Block -->
                        </div>
                    </div>
                    <!-- End Tab Content -->

                    @if ($scientificPublications->count() > 0)
                        {!! $scientificPublications->appends(Request::all())->links('vendor.pagination.front') !!}
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
