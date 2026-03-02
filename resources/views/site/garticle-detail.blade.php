@extends('layouts.site')

@section('template_title')
    {{ __('AKBT') }}
@endsection

@section('content')
    <!-- ====== MAIN CONTENT ====== -->
    <div class="page-header border-bottom">
        <div class="container">
            <div class="d-md-flex justify-content-between align-items-center py-4">
                <h1 class="page-title font-size-3 font-weight-medium m-0 text-lh-lg">{{ $article->title }}</h1>
                <nav class="woocommerce-breadcrumb font-size-2">
                    <a href="/" class="h-primary">{{ __('Home') }}</a>
                    <span class="breadcrumb-separator mx-1"><i class="fas fa-angle-right"></i></span>
                    <a href="{{ url(app()->getLocale() . '/gazeta') }}" class="h-primary">{{ __('Gazeta Articles') }}</a>
                    <span class="breadcrumb-separator mx-1"><i class="fas fa-angle-right"></i></span>{{ $article->title }}
                </nav>
            </div>
        </div>
    </div>
    <div class="site-content" id="content">
        <div class="container">
            <div class="row  space-top-2">
                <div class="content-area">
                    <main id="main" class="site-main ">
                        <div class="product">
                            <div class="container">
                                <div class="row">
                                    <div
                                        class="col-lg-5 woocommerce-product-gallery woocommerce-product-gallery--with-images images">
                                        <figure class="woocommerce-product-gallery__wrapper mb-0">
                                            <div class="">

                                                    @if ($article->image_path)
                                                        <img src="/storage/scientificPublications/photo/{{ $article->image_path }}"
                                                             class="mx-auto img-fluid" alt="{{ $article->title }}"
                                                             style="  cursor: pointer;"
                                                             onclick="showImagePopup('{{ asset('/storage/scientificPublications/photo/' . $article->image_path) }}')"
                                                             title="{{ $article->title }}">
                                                    @else
                                                        <img src="/book_no_photo.jpg" class="mx-auto img-fluid"
                                                             alt="{{ $article->title }}" title="{{ $article->title }}">
                                                    @endif

                                            </div>
                                        </figure>
                                    </div>
                                    <div class="col-lg-7 pl-lg-0 summary entry-summary">
                                        <div class="px-lg-4 px-xl-6">
                                            <h1 class="product_title entry-title font-size-7 mb-3">{{ $article->sub_title }}
                                            </h1>
                                            <div class="font-size-2 mb-4">
                                                <span class="ml-3 font-weight-medium">{{ __('Authors') }}</span>
                                                {{$article->authors}}
                                            </div>
                                            <div class="woocommerce-product-details__short-description font-size-2 mb-4">
                                                <p class="">{{ $article->dc_description }}</p>
                                                <p class="">{{ $article->content }}</p>
                                            </div>

                                            <div class="table-responsive mb-4">
                                                <table class="table table-hover table-borderless">
                                                    <tbody>

                                                    <tr>
                                                        <th class="px-4 px-xl-5">{{ __('gazeta sub_title') }}</th>
                                                        <td>{{ $article->sub_title }}</td>
                                                    </tr>

                                                    <tr>
                                                        <th class="px-4 px-xl-5">{{ __('Article Title') }}</th>
                                                        <td>{{ $article->sub_title }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="px-4 px-xl-5">{{ __('Keywords') }}</th>
                                                        <td>{{ $article->keywords }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="px-4 px-xl-5">{{ __('Newspaper issue') }}</th>
                                                        <td>{{ $article->copies }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th class="px-4 px-xl-5">{{ __('Newspaper page') }}</th>
                                                        <td>{{ $article->page_number }}</td>
                                                    </tr>

                                                    <tr>
                                                        <th class="px-4 px-xl-5">{{ __('Published Year') }}</th>
                                                        <td>{{ $article->publication_year }}</td>
                                                    </tr>


                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>
    <!-- ====== END MAIN CONTENT ====== -->



@endsection
