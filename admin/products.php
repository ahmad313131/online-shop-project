<!DOCTYPE html>
<html lang="en">
<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600&family=Big+Shoulders+Display:wght@700&display=swap" rel="stylesheet">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin | Products</title>
  <style>
    body {
      font-family: 'Cairo', sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }
    h3 {
      font-family: 'Big Shoulders Display', sans-serif;
      color: #179c3f;
      margin: 40px;
      padding: 10px;
      transition: transform 0.5s ease-in-out;
    }
    h3:hover {
      transform: scale(1.1);
    }
    .main {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-around;
      padding: 20px;
    }
    .pdiv {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      width: 300px;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 4px 4px 10px silver;
      padding: 20px;
      margin: 10px;
      transition: transform 0.3s ease;
    }
    .pdiv:hover {
      transform: translateY(-10px);
    }
    .pimg {
      width: 100%;
      height: 200px;
      border-radius: 8px;
      margin-bottom: 15px;
      object-fit: cover;
    }
    .pdiv h5 {
      font-size: 1.2em;
      color: #333;
      font-weight: 600;
      margin: 10px 0;
    }
    .pdiv p {
      font-size: 1em;
      color: #555;
      margin: 0 0 10px;
    }
    .pdelet, .pedidt {
      font-size: 1em;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 15px;
      border-radius: 5px;
      display: inline-block;
      margin: 5px;
      transition: background-color 0.5s, color 0.5s;
    }
    .pdelet {
      color: #e74c3c;
      border: 2px solid #e74c3c;
    }
    .pdelet:hover {
      background-color: #e74c3c;
      color: #fff;
    }
    .pedidt {
      color: #75e73c;
      border: 2px solid #75e73c;
    }
    .pedidt:hover {
      background-color: #75e73c;
      color: #fff;
    }
    
  </style>
</head>
<body>

  <center><h3>Admin Control Page</h3></center>
  <div class="main">

    <?php
    include('config.php');
    $result = mysqli_query($conn, "SELECT * FROM products");
    while($row = mysqli_fetch_array($result)){
      echo "
        <div class='pdiv'>
          <img src='{$row['image']}' class='pimg'>
          <h5>{$row['name']}</h5>
          <p>{$row['price']}</p>
          <a href='delete.php?id={$row['id']}' class='pdelet'>Delete Product</a>
          <a href='update.php?id={$row['id']}' class='pedidt'>Edit Product</a>
        </div>
      ";
    }
    ?>
  </div>
 <center><a href="index.php" >return to add product page</a></center>
</body>
</html>
