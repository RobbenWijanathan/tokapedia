<form action="{{ route('products.search') }}" method="get" class="search-form mb-4" role="search">
    <label class="visually-hidden" for="keyword">Product name</label>
    <input class="form-control" id="keyword" name="keyword" value="{{ request('keyword') }}" placeholder="Search products..." maxlength="255" required>
    <button class="btn btn-primary" type="submit">Search</button>
</form>

