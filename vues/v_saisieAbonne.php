<?php include 'v_entete.php'; ?>

<div class="container-fluid min-vh-100 d-flex flex-column">
    <div class="row flex-grow-1">

        <!-- Menu gauche -->
        <?php include 'v_menu.php'; ?>

        <!-- Contenu -->
        <main class="col-12 col-md-9 col-lg-10 p-5">
            <h1 class="mb-4 text-success">France-Mobilier, les pros du meuble...</h1>
			<h2 class="mb-4">Abonnement à la newletter</h2>

            <div class="card shadow-sm p-4" style="max-width: 600px;">
                <form action="index.php" method="get">
                    
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Saisissez votre adresse email :</label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control"
                               placeholder="ex : nom@exemple.com"
                               required>

                          <select name="gamme" id="gamme" class="form-select">
                <option selected value="0">Toutes les gammes</option>
				<?php
				foreach ($this->data['lesGammes'] as $uneGamme)
				{
					echo '<option value="'.$uneGamme->GetId().'">'.$uneGamme->GetLibelle().'</option>';
				}
                
				?>       
            </select>       


                    </div>

                    <input type="hidden" name="page" value="ajoutAbonne" />

                    <button type="submit" class="btn btn-success w-100">
                        S'abonner
                    </button>

                </form>
            </div>

        </main>

    </div>
	<?php include 'v_piedPage.php'; ?>
</div>
