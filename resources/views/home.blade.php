@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Our Products</h2>
        <p class="text-muted small mb-0">Browse and add items to your cart</p>
    </div>

    {{-- Carousel: show up to 5 featured product images (fallback to placeholder) --}}
    @php
        // Default external images to use when products don't have image data
        $defaultCarouselImages = [
            'https://picsum.photos/id/1011/1200/600',
            'https://picsum.photos/id/1012/1200/600',
            'https://picsum.photos/id/1013/1200/600',
            'https://picsum.photos/id/1015/1200/600',
            'https://picsum.photos/id/1016/1200/600',
        ];
    @endphp

    <div id="productCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach($products->take(5) as $i => $p)
                <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i==0 ? 'active' : '' }}" aria-current="{{ $i==0 ? 'true' : 'false' }}" aria-label="Slide {{ $i+1 }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner rounded shadow-sm overflow-hidden">
            @foreach($products->take(5) as $i => $p)
                @php
                    if (!empty($p->image)) {
                        $img = filter_var($p->image, FILTER_VALIDATE_URL) ? $p->image : asset($p->image);
                    } else {
                        // choose a default external image so the carousel always shows something
                        $img = $defaultCarouselImages[$i % count($defaultCarouselImages)];
                    }
                @endphp
                <div class="carousel-item {{ $i==0 ? 'active' : '' }}">
                    <img src="{{ $img }}" class="d-block w-100" style="height:320px; object-fit:cover;" alt="{{ $p->name }}">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded px-3 py-2">
                        <h5 class="mb-0">{{ $p->name }}</h5>
                        <small class="text-muted">₹{{ $p->price }}</small>
                    </div>
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="row g-4">
        @foreach($products as $product)
            <div class="col-12 col-sm-6 col-md-4">
                <div class="card product-card h-100 shadow-sm">
                    @php
                        // Normalize product images: support JSON array, comma-separated list, or single path/URL.
                        $images = [];
                        if (!empty($product->image)) {
                            $raw = $product->image;
                            $decoded = json_decode($raw, true);
                            if (is_array($decoded)) {
                                $images = $decoded;
                            } else {
                                // comma separated fallback
                                $parts = array_map('trim', explode(',', $raw));
                                $images = array_filter($parts, fn($v) => $v !== '');
                            }
                        }

                        // Default images to use when product has no image data
                        $defaultCardImages = [
                            'https://picsum.photos/id/1025/800/400',
                            'https://picsum.photos/id/1027/800/400',
                            'https://picsum.photos/id/1035/800/400',
                        ];

                        // If no images found, fallback to external images
                        if (empty($images)) {
                            $images = [$defaultCardImages[$product->id % count($defaultCardImages)]];
                        }

                        // Turn each entry into a usable URL (external or asset path)
                        $images = array_map(function($img){
                            return filter_var($img, FILTER_VALIDATE_URL) ? $img : asset($img);
                        }, $images);
                    @endphp

                    @if(count($images) > 1)
                        <div id="cardCarousel-{{ $product->id }}" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner" style="height:200px;">
                                @foreach($images as $ii => $imgUrl)
                                    <div class="carousel-item {{ $ii==0 ? 'active' : '' }}">
                                        <img src="{{ $imgUrl }}" class="d-block w-100" style="height:200px; object-fit:cover;" alt="{{ $product->name }}" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#cardCarousel-{{ $product->id }}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#cardCarousel-{{ $product->id }}" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    @else
                        <img src="{{ $images[0] }}" class="card-img-top" alt="{{ $product->name }}" style="height:200px; object-fit:cover;" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</div>
                        </div>

                        <div class="mt-auto d-flex align-items-center justify-content-between">
                            <div class="price">₹{{ $product->price }}</div>
                            <button class="btn btn-sm btn-primary add-to-cart" data-id="{{ $product->id }}">Add to cart</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($products->isEmpty())
        <div class="mt-4 empty-state text-center">
            <h4>No products yet</h4>
            <p class="text-muted">Please seed some products or check your database.</p>
        </div>
    @endif

@endsection

@push('scripts')
<script>
    $(function(){
        $('.add-to-cart').click(function(){
            let id = $(this).data('id');

            $.post("{{ route('cart.add') }}", {
                _token: "{{ csrf_token() }}",
                id: id
            }, function(){
                window.location.href = "{{ route('cart.index') }}";
            });
        });
    });
</script>
@endpush

