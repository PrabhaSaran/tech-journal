<!DOCTYPE html>
<html lang="zxx">

<head>
  <meta charset="utf-8">
  <title>TechnoareteTransactions on Applied Computational Intelligence and Datasciences (TTACID)</title>

  <!-- mobile responsive meta -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="plugins/bootstrap/bootstrap.min.css">
  <!-- slick slider -->
  <link rel="stylesheet" href="plugins/slick/slick.css">
  <!-- themefy-icon -->
  <link rel="stylesheet" href="plugins/themify-icons/themify-icons.css">
  <!-- animation css -->
  <link rel="stylesheet" href="plugins/animate/animate.css">
  <!-- Main Stylesheet -->
  <link href="css/style.css" rel="stylesheet">

  <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">
  <link rel="icon" href="images/favicon.ico" type="image/x-icon">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>

<body>

    <div class="cont">
    
        <?php include 'header.php';?>
 </div>


<!-- hero slider -->
<section class="page-title-section overlay" data-background="images/ban.jpg" style="background-image: url(&quot;images/backgrounds/page-title.jpg&quot;);">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <ul class="list-inline custom-breadcrumb mb-2">
          <li class="list-inline-item"><a class="text-primary font-secondary" href="index.php">Home</a></li>
          <li class="list-inline-item text-white h3 font-secondary nasted">Online Paper Submission</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<!-- /hero slider -->

<!-- banner-feature -->
<section class="bg-gray overflow-md-hidden">
  <div class="container p-0">
    <div class="row no-gutters">
        
       
      <div class="col-xl-4 col-lg-5" >
          
             <?php include 'left-sidebar1.php';?>
      </div>
      <div class="col-xl-8 col-lg-7">
          
        <div class="row feature-blocks bg-gray justify-content-between">
         
            
            <div class="col-sm-12 mb-xl-5 mb-lg-3 mb-4 text-center text-sm-left">
            <h3 class="mb-xl-4 mb-lg-3 mb-4">Online Paper Submission  </h3>
                
        <form action="" method="POST">
           <div class="mt-5"> <label><strong>General Information :</strong></label>
          <input type="text" class="form-control mb-3" id="name" name="name" placeholder="Title of Manuscript " required=""></div>
             <div class="mt-4">  <label><strong>Author(s) Information :</strong></label>
              <input type="text" class="form-control mb-3" id="name" name="name" placeholder="Corresponding Author First Name" required=""></div>
            <input type="text" class="form-control mb-3" id="name" name="name" placeholder="Corresponding Author Last Name" required="">
          <input type="email" class="form-control mb-3" id="mail" name="mail" placeholder="Corresponding Author Email" required="">
             <input type="text" class="form-control mb-3" id="name" name="name" placeholder="Corresponding Author Phone Number" required="">
          <input type="text" class="form-control mb-3" id="subject" name="subject" placeholder="University/Institute/Organization" required="">
          <textarea name="message" id="message" class="form-control mb-3" placeholder="Additional Authors if any" required=""></textarea>
             <textarea name="message" id="message" class="form-control mb-3" placeholder="Abstract " required=""></textarea>
         
            
            <div class="search-form-item form-group file-upload row mt-5 mb-4">
                                <div class="col-sm-2 col-padding"><label><strong>File Upload</strong></label>
                                    </div>
                                    <div class="col-sm-8">
                                    <input type="file" class="" name="attachment" id="fileToUpload" accept=".doc, .docx, .pdf" size="50" value="" required="" style="border: none;">
                                    </div>
                                </div>
            
            
            <button type="submit" value="send" class="btn btn-primary">Submit </button>
            
         <p class="mt-4"><strong>If you are unable to submit your research article in this portal, send your paper to editor@--------------.net
</strong></p>
        </form>
               

                
               
            </div>
            
            
         
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /banner-feature -->

   
   <?php include 'footer.php';?>


<!-- jQuery -->
<script src="plugins/jQuery/jquery.min.js"></script>
<!-- Bootstrap JS -->
<script src="plugins/bootstrap/bootstrap.min.js"></script>
<!-- slick slider -->
<script src="plugins/slick/slick.min.js"></script>

<script src="js/script.js"></script>

</body>

</html>