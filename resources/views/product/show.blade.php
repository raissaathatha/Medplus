@extends('layouts.main')

@section('content')

<div id="thetop"></div>
<div id="backtotop">
  <a href="#" id="scroll">
    <i class="las la-arrow-up"></i>
  </a>
</div>


<div class="d-flex justify-content-center align-items-center" style="height: 18vh;">
</div>

  <section class="ftco-section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 mb-5 ftco-animate">
          @if ($product->image)
            <img src="{{ asset('storage/' . $product->image) }}"
              class="img-fluid" alt="{{ $product->name }}">
          @else
            <img src="{{ asset('storage/product-image/product-default.jpg') }}"
              class="img-fluid" alt="{{ $product->name }}">
          @endif
        </div>

        <div class="col-lg-6 product-details pl-md-5 ftco-animate">
          <h3>{{ $product->name }}</h3>
          <div class="rating d-flex">
            <p class="text-left">
              <a href="#" class="mr-2" style="color: #000;">500 <span
                  style="color: #bbb;">Sold</span></a>
            </p>
          </div>
          <p class="price"><span>Rp
              {{ number_format($product->price, 0, ',', '.') }}</span></p>
          <p>
            {{ $product->detail }}
          </p>

          @if ($cart->where('id', $product->id)->count())
            <h5>Already In Cart</h5>
          @else

            <form action="{{ route('cart.store') }}" method="POST">
              @csrf
              <input type="hidden" name="product_id" value="{{ $product->id }}">

              <div class="row mt-4">
                <div class="input-group col-md-6 d-flex mb-3">
                  <span class="input-group-btn mr-2">
                    <button type="button" class="quantity-left-minus btn bg-light-green"
                      data-type="minus" data-field="">
                      <i class="ion-ios-remove"></i>
                    </button>
                  </span>
                  <input type="text" id="quantity" value="1" name="quantity"
                    class="form-control input-number" min="1" max="100">
                  <span class="input-group-btn ml-2">
                    <button type="button" class="quantity-right-plus btn bg-light-green"
                      data-type="plus" data-field="">
                      <i class="ion-ios-add"></i>
                    </button>
                  </span>
                </div>
              </div>
              <p>
                <button type="submit" class="btn bg-light-green py-3 px-5">
                  Add to Cart
                </button>
              </p>
            </form>

          @endif
        </div>


      </div>
    </div>
  </section>

@endsection

@section('script')

  <script>
    $(document).ready(function() {

      var quantity = 0;
      $('.quantity-right-plus').click(function(e) {

        // Stop acting like a button
        e.preventDefault();
        // Get the field name
        var quantity = parseInt($('#quantity').val());

        // If is not undefined

        $('#quantity').val(quantity + 1);


        // Increment

      });

      $('.quantity-left-minus').click(function(e) {
        // Stop acting like a button
        e.preventDefault();
        // Get the field name
        var quantity = parseInt($('#quantity').val());

        // If is not undefined

        // Increment
        if (quantity > 0) {
          $('#quantity').val(quantity - 1);
        }
      });
    });
  </script>

@endsection
