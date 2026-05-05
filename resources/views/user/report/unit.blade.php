<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Unit Issue | LSI Sympus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #a04100 0%, #ff6b00 100%); }
        .card-shadow { box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.03); }
        .input-focus:focus { border-color: #ff6b00; ring-color: #ff6b00; box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.1); }
    </style>
</head>
<body class="bg-gray-50">

    <div class="hero-gradient text-white">
        <div class="max-w-4xl mx-auto px-4 py-12 md:py-16">
            <h1 class="text-3xl md:text-4xl font-bold">Report Unit Issue</h1>
            <p class="text-orange-100 mt-2">Let us know if there's a problem with a specific unit.</p>
        </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 py-10">
        <div class="bg-white rounded-2xl card-shadow p-6 md:p-8">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded-xl mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded-xl mb-4">{{ session('error') }}</div>
            @endif
            <form action="{{ route('user.report.unit.store') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label class="block font-semibold text-gray-700 mb-2">Select Unit <span class="text-red-500">*</span></label>
                    <select name="unit_id" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none input-focus" required>
                        <option value="">-- Choose a unit --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->nama }} ({{ $unit->kode }})</option>
                        @endforeach
                    </select>
                    @error('unit_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label class="block font-semibold text-gray-700 mb-2">Issue Type <span class="text-red-500">*</span></label>
                    <select name="reason" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none input-focus" required>
                        <option value="">Select issue type</option>
                        <option value="facility">Facility problem (broken equipment, unclean)</option>
                        <option value="service">Poor service / unhelpful staff</option>
                        <option value="accessibility">Accessibility issue</option>
                        <option value="safety">Safety concern</option>
                        <option value="other">Other</option>
                    </select>
                    @error('reason') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label class="block font-semibold text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="5" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none input-focus" placeholder="Please provide detailed information..."></textarea>
                    @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-xl transition">
                        <i class="fas fa-paper-plane mr-2"></i> Submit Report
                    </button>
                    <a href="{{ route('user.rating') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-3 px-6 rounded-xl transition">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
