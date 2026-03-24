<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="carousel.css">
    <link rel="stylesheet" href="bootstrap.min.css">
    <script src="bootstrap.bundle.min.js"></script>
</head>
<style>
    * {
        font-family: Georgia, 'Times New Roman', Times, serif;
    }

    .navbar {
        width: 100%;
        background-color: #A55166;
        color: #F8D8DE;
        padding: 10px;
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

    .main {
        width: 300px;
        padding: 50px;
        margin-top: 50px;
        background: #e2b4c1;
        box-shadow: 0 0 20px;
        border-radius: 10px;
        height: 90%;
    }

    h1 {
        font-size: 25px;
    }

    input[type="submit"] {
        margin-top: 20px;
        background-color: #D38C9D;
        border-radius: 10px;
        transition: 0.5s;
        width: 80px;
        height: 30px;
        outline: none;
        border: none;
        margin-left: 5px;
    }

    input[type="submit"]:hover {
        background-color: #F8D8DE;
    }

    input[type="text"] {
        width: 200px;
        border-radius: 10px;
        outline: none;
        border: none;
    }

    .tible {
        border: 1px solid black;
        border-collapse: collapse;
        min-width: 800px;
        height: 35px;
        margin-left: 20px;
        text-align: center;
        margin-top: 50px;
        background-color: #F8D8DE;
    }

    .container {
        display: flex;
    }

    #image {
        width: 15%;
    }

    th, td {
        padding: 10px;
    }

</style>
<body>
    <nav class="navbar">
        <div class="logo"><b>VICThreads</b></div>
        

        <div class="searchto">
            <input type="text" placeholder="Search" class="placeholder">
            <button class="s">Search</button>
        </div>
    </nav>

    <div class="container">
        <div class="main">
            <h1>Form</h1>
            <form action="insertAdmin.php" method="post">

                <label for="product_id">Product ID:</label>
                <input type="text" id="product_id" name="product_id">

                <label for="product_name">Product Name:</label>
                <input type="text" id="product_name" name="product_name">

                <label for="product_stock">Product Stock</label>
                <input type="text" id="product_stock" name="product_stock">

                <label for="product_price">Product Price</label>
                <input type="text" id="product_price" name="product_price">

                <label for="product_img">Product Image</label>
                <input type="file" id="product_img" name="product_img">

                <input type="submit" name="Update" value="Update">
                <input type="submit" name="Submit" value="Submit">
            </form>
        </div>

        <table class="tible" border="1">
            <thead>
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Product Stock</th>
                        <th>Product Price</th>
                        <th>Product Image</th>
                        <tbody>
                            <?php
                            include 'insert.php';
                            $sql = "SELECT * FROM product";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                        <td>{$row["product_id"]}</td>
                                        <td>{$row["product_name"]}</td>
                                        <td>{$row["product_stock"]}</td>
                                        <td>{$row["product_price"]}</td>";
                                        ?>
                                        <td><img id="image" src="showing.php?id=<?php echo $row["product_id"]; ?>" alt=""></td>

                                            <?php

                                } 
                            } else {
                                echo "<td colspan='5'>No products Available.</td>";
                            }
                            ?>
                        </tbody>
                    </tr>
                </thead>
            </thead>
        </table>
    </div>
    
</body>
</html>