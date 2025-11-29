<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Trending Products</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Poppins", sans-serif;
    }
    h2 {
      font-weight: 700;
    }
    .card {
      border: none;
      border-radius: 12px;
      overflow: hidden;
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    .card img {
      object-fit: cover;
      height: 220px;
    }
    .card-title {
      font-size: 1rem;
      font-weight: 600;
    }
    .btn-outline-primary {
      border-radius: 30px;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <!-- Trending Products Section -->
   <!-- <a class="btn btn-info" href="{{ url('show-cart') }}">show cart</a> -->
  <section id="trending" class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold">🔥 Trending Products</h2>
         <a href="{{ url('product') }}" class="btn btn-light btn-sm">product</a>
        <p class="text-muted">Most popular items this week</p>
      </div>

      <div class="row g-4">
        <!-- Product 1 -->
          @foreach ($product as $p)
    
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="card shadow-sm h-100">
            <img src="data:image/jpeg;base64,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" class="card-img-top" alt="Smart Watch">
            <div class="card-body text-center">
              <h5 class="card-title mb-2">{{$p->name}}</h5>
              <p class="text-primary fw-bold">${{$p->price }}</p>
              <a href="{{ url('add-to-cart/' . $p->id) }}" class="btn btn-outline-primary btn-sm">Add to Cart</a>
            </div>
          </div>
        </div>
        @endforeach

    </div>
  </section>
  <botton class="btn btn-info">quentity={{ $total_q  }}piece</botton>
  <botton class="btn btn-info">sub total={{ $sub_total }}tk</botton>
  <botton class="btn btn-info">total={{ $total }}tk</botton>
  <a href="{{ url('cart-clear') }}" class="btn btn-info">clear cart</a>
  <div class="container">
    <table class="table">
  <thead> 
      <th scope="col">id</th>
      <th scope="col">product id</th>
      <th scope="col"->price</th>
      <th scope="col">quantity</th>
      <th scope="col">action</th>
    </tr>
  </thead>
  <tbody>
    @foreach ( $cart as  $c)
    <tr>
      <th scope="row">{{ $c->id }}</th>
      <td>{{ $c->name}}</td>
      <td>{{ $c->price }}</td>
      <td>{{ $c->quantity }}</td>
      <td><a href="{{ 'delete-cart/'.$c->id }}">Delete</a></td>
    </tr>
      @endforeach
  </tbody>
</table>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
