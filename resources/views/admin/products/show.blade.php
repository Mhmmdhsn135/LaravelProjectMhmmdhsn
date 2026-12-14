<div>
    @php $allImages = collect(); @endphp
    @if($product->image_url) @php $allImages->push($product->image_url); @endphp @endif
    @foreach($product->images as $img) @php $allImages->push($img->url); @endphp @endforeach

    <div class="card-fantasy p-6 flex items-center justify-center min-h-[400px]" style="background: linear-gradient(135deg, #a2d2ff40, #ffc8dd40);">
        @if($allImages->isNotEmpty())
            <img id="main-image" src="{{ $allImages->first() }}" alt="{{ $product->name }}" class="max-h-[400px] rounded-2xl object-contain">
        @else
            <span class="text-[10rem]">🎁</span>
        @endif
    </div>

    @if($allImages->count() > 1)
        <div class="flex gap-2 mt-3 overflow-x-auto">
            @foreach($allImages as $url)
                <img src="{{ $url }}"
                     onclick="document.getElementById('main-image').src = this.src"
                     class="w-20 h-20 object-cover rounded-xl cursor-pointer border-2 hover:border-[#669bbc]">
            @endforeach
        </div>
    @endif
</div>
