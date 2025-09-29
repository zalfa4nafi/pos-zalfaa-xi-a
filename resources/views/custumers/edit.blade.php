<h3>Add Cust</h3>
<form action="{{ route('customer.update', $dataeditcustomer->custumer_id)}}" method="POST">
    {{ csrf_field() }}
    @method('PUT')
    <label>Nama : </label>
    <input type="text" name="name" value="{{$dataeditcustomer->name}}" required>
    <br>
    <label>No Telp : </label>
    <input type="text" name="phone" value="{{$dataeditcustomer->phone}}" required>
    <br>
    <label> Alamat : </label>
    <textarea name="address">{{$dataeditcustomer->address}}</textarea>
    <br>
    <button type="submit">update</button>
</form>