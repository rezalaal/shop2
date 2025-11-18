<div class="bg-white p-2 mt-4 shadow-xl">
    <ul class="flex gap-2 text-xs justify-center">
        <li>
            <a href="/" wire:navigate>خانه</a>
        </li>
        @foreach ($categories as $category)
            <li>
                <a href="/category/{{ $category->id }}" wire:navigate>
                    {{ $category->title }}
                </a>
            </li>
        @endforeach
        <li>تماس با ما</li>
    </ul>
</div>
