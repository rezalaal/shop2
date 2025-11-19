<div class="mt-4 flex justify-center w-full">
    <div class="p-4 bg-linear-[90deg,blue,red] m-4 rounded-lg shadow-lg w-full text-white">
        <h2 class="text-center font-black">{{ $ad?->title }}</h2>
        <p class="text-center text-xs">{{ $ad?->description }}</p>
        <a href="/product/{{ $ad?->product?->id }}" class="mx-auto block mt-2 bg-red-500 px-4 border-0 py-1 rounded-full w-48 text-center">مشاهده محصول</a>
    </div>
</div>
