<!DOCTYPE html>
<html>
  <head> 
  @include('admin.css')
  <style>
    table
    {
        border:1px solid skyblue;
        margin:auto;
        width:1000;
    }
    th
    {
        color:white;
        font-weight:bold;
        font-size:20;
        text-align:center;
        background-color:red;
        padding:10px;

    }
    td{
        color:white;
        font-weight:bold;
        text-align:center;
        padding:10px;
    }
  </style>

  </head>
  <body>

       @include('admin.header')
       @include('admin.sidebar')
    
   
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

          <table>
            <tr>
                <th>Customer Name</th>
                <th>Customer Email</th>
                <th>Customer Phone</th>
                <th>Customer Address</th>
                <th>Food Title</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Image</th>
                <th>Delivery Status</th>

            </tr>
            @foreach($data as $data);
            <tr>
               <td>{{$data->name}}</td>
               <td>{{$data->email}}</td>
               <td>{{$data->phone}}</td>
               <td>{{$data->address}}</td>
               <td>{{$data->title}}</td>
               <td>{{$data->quantity}}</td>
               <td>{{$data->price}}</td>
               <td><img src="food_img/{{$data->image}}" alt="" width="150"></td>
               <td>{{$data->delivery_status}}</td>

            </tr>
            @endforeach


            
          </table>
    
          </div>
            
      </div>
    </div>
    @include('admin.js')

  </body>
</html>