<?php
require ("templates/head.php");
require ("templates/header.php");
?>
<section class="listadop container">
            
 <div class= "row">
 <div class= "col-md-4">
 
 <div class="card">
          <div class="card-header">Recuperar Contraseña</div>
          <div class="card-body text-center">
          <div class="card-text">

            <div class="alert alert-warning">Esta función todavía no está disponible. Si te olvidaste la contraseña, escribinos.</div>
            	 
				 <?php require("flash_message.php"); ?>
			
			<form action="" method="POST" onsubmit="return false;">
							
							<div class="form-group">
						
								<div class="col-md-9">
									<input type="email" class="form-control" name="email" placeholder="Email" aria-label="Email" required disabled>
								</div>
							</div>
							
						
							
							<div class="form-group">                                      
								<div class="col-md-offset-3 col-md-9">
									<button id="btn-signup" name="Guardar" type="submit" class="btn btn-success" disabled><i class="icon-hand-right"></i>Recuperar</button> 
								</div>
							</div>
			
          
          </form>
		  
		   </div>
       <!-- card text -->
       </div>
       <!-- text center -->
       </div>
       <!-- card -->
		</div> <!-- /col-md-6 -->

    </div> <!-- row -->
  </section>
 <?php require ("templates/footer.php"); ?>