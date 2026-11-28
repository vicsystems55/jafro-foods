@extends('admin.layout')
@section('title','Products')
@section('content')
<div class="admin-heading"><div><span>Catalogue</span><h1>Products</h1><p>Control the product range displayed on the public website.</p></div><a class="admin-button" href="{{ route('admin.products.create') }}">Add product</a></div>
<section class="admin-panel"><div class="table-wrap"><table><thead><tr><th>Product</th><th>Range</th><th>Order</th><th>Visibility</th><th></th></tr></thead><tbody>@foreach($products as $product)<tr><td class="product-cell">@if($product->image)<img src="{{ asset($product->image) }}" alt="">@endif<span><strong>{{ $product->name }}</strong><small>{{ $product->flavour }}</small></span></td><td>{{ $product->range_type }}</td><td>{{ $product->sort_order }}</td><td><span class="status {{ $product->is_active ? 'status--qualified' : 'status--closed' }}">{{ $product->is_active ? 'Published' : 'Hidden' }}</span></td><td><a href="{{ route('admin.products.edit',$product) }}">Edit</a></td></tr>@endforeach</tbody></table></div></section>
@endsection
