<div class="p-4">
    <h1>{{ __('dashboard.products_list') }}</h1>
    <input wire:model.live='q' type="text" placeholder="search" class="w-full bg-white px-2 py-1 rounded-full">
    <table class="mt-4">
        <tr>
            <th>#</th>
            <th>نام محصول</th>
            <th>دسته بندی</th>
            <th>قیمت</th>
            <th></th>
        </tr>
        @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->title }}</td>
                <th>{{ $product->price }} ﷼</th>
            </tr>
        @endforeach
    </table>
    <div class="flex justify-center gap-4">
        {{ $products->links() }}
    </div>
</div>
