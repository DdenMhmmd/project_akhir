<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate Your Experience | LSI Sympus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .rating-star { cursor: pointer; transition: all 0.2s; font-size: 2rem; }
        .rating-star:hover { transform: scale(1.1); }
        .hero-gradient { background: linear-gradient(135deg, #a04100 0%, #ff6b00 100%); }
        .card-shadow { box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.03); }
        .input-focus:focus { border-color: #ff6b00; ring-color: #ff6b00; box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.1); }
    </style>
</head>
<body class="bg-gray-50">

    <div class="hero-gradient text-white">
        <div class="max-w-7xl mx-auto px-4 py-16 md:py-24">
            <div class="text-center md:text-left md:flex md:justify-between md:items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight">Rate Your Experience</h1>
                    <p class="text-orange-100 mt-3 text-lg max-w-2xl">Your feedback helps us improve campus services and create a better environment for everyone.</p>
                </div>
                <div class="mt-6 md:mt-0">
                    <img src="https://placehold.co/400x200/fef3e8/a04100?text=Feedback+Review+dan+Rating+User" alt="Feedback Review dan Rating User" class="rounded-xl shadow-lg max-w-xs mx-auto md:mx-0">
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl card-shadow overflow-hidden">
            <div class="p-6 md:p-8">
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded-xl mb-4">{{ session('success') }}</div>
                @endif
                <form action="{{ route('user.rating.store') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Select Unit <span class="text-red-500">*</span></label>
                        <select name="unit_id" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none input-focus transition" required>
                            <option value="">-- Choose a unit --</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->nama }} ({{ $unit->kode }})</option>
                            @endforeach
                        </select>
                        @error('unit_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Your Rating <span class="text-red-500">*</span> <span class="text-sm font-normal text-gray-500">(max 4.5)</span></label>
                        <div class="flex items-center gap-1 rating-stars" id="ratingStars">
                            @for($i = 1; $i <= 5; $i++) <i class="far fa-star rating-star text-gray-300" data-value="{{ $i }}"></i> @endfor
                        </div>
                        <input type="hidden" name="rating" id="ratingValue" required>
                        @error('rating') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        <p class="text-sm text-gray-500 mt-2">Klik sisi kiri bintang untuk setengah nilai (contoh: 4.5)</p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Your Name (Optional)</label>
                        <input type="text" name="reviewer_name" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none input-focus transition" placeholder="e.g., John Doe">
                    </div>

                    <div class="mb-8">
                        <label class="block text-gray-700 font-semibold mb-2">Tell us how we can improve...</label>
                        <textarea name="comment" rows="4" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none input-focus transition" placeholder="Share your thoughts..."></textarea>
                    </div>

                    <button type="submit" class="w-full hero-gradient text-white font-bold py-3 rounded-xl text-lg transition transform hover:scale-[1.01] active:scale-95 shadow-md">
                        <i class="fas fa-paper-plane mr-2"></i> Submit Feedback
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('user.report.unit.form') }}" class="inline-flex items-center gap-2 text-orange-600 hover:text-orange-700 font-medium">
                <i class="fas fa-flag"></i> Report a problem with a unit
            </a>
        </div>

        <div class="mt-10 text-center text-gray-500 text-sm">
            <i class="fas fa-heart text-orange-500 mr-1"></i> Your voice matters. Every review helps us grow.
        </div>
    </div>

    <script>
        const stars = document.querySelectorAll('.rating-star');
        const ratingInput = document.getElementById('ratingValue');
        let currentRating = 0;
        function updateStars(rating) {
            stars.forEach((star, index) => {
                const starValue = index + 1;
                if (rating >= starValue) {
                    star.classList.remove('far', 'fa-star-half-alt');
                    star.classList.add('fas');
                } else if (rating >= starValue - 0.5 && rating < starValue) {
                    star.classList.remove('far', 'fas');
                    star.classList.add('fas', 'fa-star-half-alt');
                } else {
                    star.classList.remove('fas', 'fa-star-half-alt');
                    star.classList.add('far');
                }
            });
        }
        stars.forEach((star, idx) => {
            star.addEventListener('click', (e) => {
                const starNumber = idx + 1;
                const rect = star.getBoundingClientRect();
                const isHalf = (e.clientX - rect.left) < rect.width / 2;
                let newRating = starNumber;
                if (isHalf) newRating = starNumber - 0.5;
                if (newRating < 0) newRating = 0;
                if (newRating > 4.5) newRating = 4.5;
                currentRating = newRating;
                ratingInput.value = currentRating;
                updateStars(currentRating);
            });
            star.addEventListener('mouseenter', (e) => {
                const starNumber = idx + 1;
                const rect = star.getBoundingClientRect();
                const isHalf = (e.clientX - rect.left) < rect.width / 2;
                let hoverRating = starNumber;
                if (isHalf) hoverRating = starNumber - 0.5;
                if (hoverRating > 4.5) hoverRating = 4.5;
                stars.forEach((s, i) => {
                    const sVal = i + 1;
                    if (hoverRating >= sVal) {
                        s.classList.remove('far', 'fa-star-half-alt');
                        s.classList.add('fas');
                    } else if (hoverRating >= sVal - 0.5 && hoverRating < sVal) {
                        s.classList.remove('far', 'fas');
                        s.classList.add('fas', 'fa-star-half-alt');
                    } else {
                        s.classList.remove('fas', 'fa-star-half-alt');
                        s.classList.add('far');
                    }
                });
            });
        });
        document.querySelector('.rating-stars').addEventListener('mouseleave', () => updateStars(currentRating));
    </script>
</body>
</html>
