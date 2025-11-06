@extends('front.layouts.app')
@section('content')
<main class="main-content">

    <div class="container mt-5">
  <h2 class="text-center mb-4">Processing...</h2>

  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
    var options = {
        "key": "{{ env('RAZORPAY_KEY') }}", // Key ID from Razorpay Dashboard
        "amount": {{ $amount }},
        "currency": "MYR",
        "name": "MODERN HOME",
        "description": "Order Payment",
        "image": "{{ asset('front-assets/images/logo.jpg') }}",
        "order_id": "{{ $orderId }}", // Razorpay order ID

        "handler": function (response) {
            // ✅ Send payment details to Laravel for verification
            fetch("{{ route('payment.verify') }}", {
                method: "POST",
                headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                body: JSON.stringify({
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_signature: response.razorpay_signature
                })
            })
            .then(res => res.json())
            .then(data => {
                // ✅ Redirect based on the response
                window.location.href = data.redirect_url;
            })
            .catch(err => {
                console.error("Payment verification error:", err);
                window.location.href = "{{ route('payment.failed') }}";
            });
        },

        "prefill": {
            "name": "{{ $name }}",
            "email": "{{ $email }}",
            "contact": "{{ $phone }}"
        },

        "notes": {
            "address": "Spain, Kompleks Sukan Kelana Jaya SS7, 47301 Petaling Jaya, Selangor, Malaysia"
        },

        "theme": {
            "color": "#3399cc"
        }
    };

    // ✅ Open Razorpay Checkout automatically
    var rzp1 = new Razorpay(options);
    rzp1.open();
</script>


</div>

</main>
@endsection
