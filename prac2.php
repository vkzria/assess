<?php
include("insert.php");
$sql = "SELECT * FROM product";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="carousel.css">
    <link rel="stylesheet" href="bootstrap.min.css">
    <script src="bootstrap.bundle.min.js"></script>
</head>
<style>
  @font-face {
        font-family: creato ;
        src: url(font/CreatoDisplay-Regular.otf);
    }

    * {
        font-family: creato;
    }

    .navbar {
        width: 100%;
        background-color: blue;
        color:  #F8D8DE;
        padding: 20px;
        gap: 19px;
        align-items: center;
        display: flex;
        z-index: 99;
        top: 0;
        position: sticky;
    }

    .navbar a {
        text-decoration: none;
        color: white;
    }

    .search {
        margin-right: 209px;
    }

    .searchto {
        margin-left: 300px;
    }

    .placeholder {
        border-radius: 10px;
        padding: 5px;
        color: white;
    }

    .s {
        width: 100px;
        padding: 5px 5px;
        margin-top: 5px;
        background-color: #F8D8DE;   
        border-radius: 10px;
        cursor: pointer;
     }

     .s:hover {
      background-color: #D38C9D;
      transition: 0.5s; 
     }

    .buy-now , .add-cart {
        width: 100px;
        padding: 5px 5px;
        margin-top: 5px;
        background-color:  #D38C9D;   
        border-radius: 10px;
        cursor: pointer;
        outline: none;
        border: none;
     }

     .add-cart{
      margin-right: 10px;
     }

     .buy-now:hover , .add-cart:hover {
      background-color: #F8D8DE;
      transition: 0.5s;
     }

     .btn-group {
      margin-top: 15px;
      margin-right: 5px;
     }

    .main  {
        display: flex;
        padding: 25px;
        gap: 10px;
  
    }

    .pr-box {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 15px;
      /*tinanggal ko ang width */
      justify-items: center;
      padding: 10px;
      
    }

    .product-card {
        width: 100%;
        max-width: 260px;
        padding: 15px;
        background-color: dirtywhite;
        display: flex;
        flex-direction: column;
        object-fit: fill;
        box-sizing: border-box;
        
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);  
        border-radius: 10px;
     }

     .product-img-holder {
      width: 100%;
      height: 270px;
      overflow: hidden;
      margin-bottom: 15px;
      border-radius: 5px;
     }

     .product-img-holder img {
      width: 100%;
      height: 100%;
      object-fit: cover; 
     }
     
    .label-box {
      text-align: left;
    }

    .carousel img {
        display: block;
        margin: auto;
        width: 100%;
        opacity: 0.5;
     }

     .container a {
      background-color: #A55166;
      color: #F8D8DE;
      border-color: black;
    }

    .container a:hover {
      background-color: #F8D8DE;
      color: black;
      border-color: black;
    }
      
     .btn btn-lg btn-primary {
       background-color: #f9dfdf;
     }

    .mainpic {
        margin-left: 200px;
    }
    
    h6 {
        padding: 20px;
        text-align: center;
        background-color: #A55166;
    }

    h1, p  {
     color: black;
    }

    @media(max-width: 500px) {
      .product-img-holder {
        height: 160px;
      }
    }

    h2 {
      text-align: center;
    }

    #modal {
      width: 150%;  
      height: 330px;
      background-color: #f9dfdf;
      display: flex;
      opacity: 0;
      border-radius: 15px;
    }
    #modal.show {
      opacity: 1;
    }

    #img-modal {
      width: 100%;
      height: 280px;
      margin-top: 25px;
      padding-left: 20px;
      border-radius: 15px;
    }

    .modal-info {
      margin-top: 28px;
      padding-left: 40px;
    }

    .modal-right {
      margin-top: 8px;
      padding-left: 40px;
    }

    .modal-right label {
      font-size: 19px;
    }

    #name-modal {
      font-size: 30px;
    }

    #price-modal {
      font-size: 20px;
    }

    #stock-modal {
      font-size: 19px;
    }

    input[type=text] {
      width: 200px;
      display: flex; /*kapag nilagay ko to nagagalaw ang nav */
      border: none;
      border-radius: 5px;
      padding: 5px;
    }

    input[type=number] {
      width: 150px;
      margin-bottom: 10px;
      display: flex;
      border: none;
      outline: none;
      border-radius: 5px;
      padding: 5px;
    }

    .place-order {
      width: 100px;
      margin-top: 10px;
      background-color: #D38C9D;
      color: black;
      border: none;
      outline: none;
      border-radius: 10px;
      padding: 5px;
    }

    .place-order:hover {
      background-color: aliceblue;
      transition: 0.5s;
    }

    .exit-button {
      cursor: pointer;
      margin-left: 200px;
      background-color: #D38C9D;
      padding: 5px;
      border-radius: 10px;
    }

    
</style>

<body>
    <nav class="navbar">
        <div class="logo"><b>Ecommerce</b></div>
    </nav>

      

<section class="main">
    
<div class="pr-box">
  <?php
  if ($result->num_rows > 0) {
    while($product = $result->fetch_assoc()) {
  ?>

    <div class="product-card">
      <!-- IMAGE HOLDER -->
      <div class="product-img-holder">
        <img src="<?php echo $product['product_img']; ?>">
      </div>

      <!-- PRODUCT NAME -->
      <div class="product-name"><b> <?php echo $product['product_name']; ?></b>
      </div>

      <!-- PRICE LABEL -->
      <div class="label-box">
        <strong>Price:</strong> ₱<?php echo number_format($product['product_price'], 2); ?>
      </div>

      <!-- STOCK LABEL -->
      <div class="label-box">
        <strong>Stocks Available:</strong> <?php echo $product['product_stock']; ?>
      </div>

      <!-- BUTTONS -->
      <div class="btn-group">

        <button class="buy-now" onclick="buyNow(<?php echo $product['product_id']; ?>,
          '<?php echo addslashes($product['product_name']); ?>',
          <?php echo $product['product_price']; ?>,
          <?php echo $product['product_stock']; ?>,
          '<?php echo $product['product_img']; ?>'
        )">
          Buy Now
        </button>

        
      </div>
    </div>

  
    <?php
    }
  } else {
    echo "<p>No products available.</p>";
  }
  $conn->close();
  ?>

    <form method="post" action="product.php">
      <div id="modal">
        <div class="img-modal"><img src="" alt="Product Image" id="img-modal" ></div>
        <input type="hidden" name="product_id" id="product_id">

        <div class="modal-info">
          <div id="name-modal"><strong><span id="name"></strong></span><br></div>
          <div id="price-modal"><span>PHP </span><span id="price"></span><span id="price2">.00</span></div>
          <div id="stock-modal"><strong><span id="stocks"></strong></span> Stocks Available</span></div>
          <div class="quantity-modal"><strong> Quantity: </strong><input type="number" name="total_order" id="total_order"></div>
          <div class="quantity-modal"><strong> Total Price: </strong><input type="number" name="total_price" id="total_price"></div>
          
      </div>

       
      <div class="modal-right">
        <span class="exit-button" id="exit-button">X</span>
        <h3><strong>Delivery Details</strong></h3>
          <label>Customer Name:</label>
          <input type="text" name="customer_name" required>
            
          <label>Address:</label>
          <input type="text" name="address" required>

          <label>Contact Number:</label>
          <input type="text" name="contact">
          <input type="submit" value="Place order" class="place-order" required>
      </div>
      </div>
    </form>

    <br>
</section>
  <br>
    

    <script>
      function buyNow(id, name, price, stocks, img) {
        currentPrice = price;

        document.getElementById("product_id").value = id;
        document.getElementById("name").innerText = name;
        document.getElementById("price").innerText = price;
        document.getElementById("stocks").innerText = stocks;

        document.getElementById("img-modal").src = img;

        document.getElementById("total_order").value = 1;
        updateTotal();

        document.getElementById("modal").classList.add('show');
      }
      function updateTotal() {
        let quantity = document.getElementById("total_order").value;
        let total = currentPrice * quantity;

        document.getElementById("total_price").value = total.toFixed(2);

        document.getElementById("total_order").addEventListener("input", updateTotal);
      }

      document.getElementById("exit-button").addEventListener('click', function() {
        document.getElementById("modal").classList.remove('show');
      });
    </script>
</body>

<!-- #modal {
      margin-left: 35px;
      margin-top: 35px;
      display: flex;
      width: 120%;
      border: 1px solid black;
      background-color: #f9dfdf;
      border-radius: 10px;
      overflow-y: auto;
      opacity: 0;
     
    }
    #modal.show {
      opacity: 1;
      display: flex;
    }

    #img-modal {
      width: 350px;
      max-width: 180px;
      height: 280px;  
      margin-bottom: 10px;
      margin-top: 15px; 
      margin-left: 10px;
      border-radius: 10px;
    }

    #name-modal {
      margin-top: 30px;
      margin-bottom: 10px;
      font-size: 25px;
    }
    
    .modal-info {
      margin-left: 50px;
      margin-bottom: 20px;
      width: 100%;
    }

    .modal-right {
      margin-right: 40px;
      margin-top: 40px;
      
    }

    .modal-right input {
      width: 85%;
      border-radius: 5px;
      border: none;
      outline: none;
    }

    /*input[type=text] {
      border: none;
      outline: none;
      margin-top: 5px;
      border-radius: 5px;
      margin-left: 10px;
      width: 50px;
    } */

    input[type=number] {
      width: 60%;
    }

    #exit-button {
      margin-left: 50px;
      top: 5px;
      right: 15px;
      cursor: pointer;
    }

    #total_order , #total_price {
      border-radius: 15px;
      padding: 5px;
      border: none;
      outline: none;
      margin-top: 10px;
    }

    .place-order {
      border-radius: 10px;
      border: none;
      margin-top: 20px;
      margin-bottom: 10px;
      width: 40px;
      padding: 5px 5px;
      background-color:  #D38C9D; 
      margin-right: 30px;
    }

    .place-order:hover {
      background-color:  aliceblue;
      transition: 0.5s;
} -->
</html>




