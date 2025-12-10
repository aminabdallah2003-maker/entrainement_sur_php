<?php
include("./config/database.php");
$connexion = connect_to_DB();
$sql = "SELECT * FROM contacts ORDER BY id ASC";
$resultat = mysqli_query($connexion, $sql);
 var_dump($resultat); 
$contacts = mysqli_fetch_all($resultat, 1);
// tableau pour telephone//
$sql_phones = "SELECT * FROM telephones ";
$resultat = mysqli_query($connexion, $sql_phones);
$telephones = mysqli_fetch_all($resultat, 1);
// tableau pour adresse//
$sql_adresses = "SELECT * FROM adresses ";
$resultat = mysqli_query($connexion, $sql_adresses);
$adresses = mysqli_fetch_all($resultat, 1);



?>
<?php require('parciale/header.php') ?>





<table class="table">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">Nom</th>
      <th scope="col">Prenom</th>
      <th scope="col">Email</th>
      <th scope="col">Date de creation </th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($contacts as $personne) : ?>
    <tr>
      <th scope="row"><?= $personne ['id'] ?></th>
      <td><?= $personne ['nom'] ?></td>
      <td><?= $personne ['prenom'] ?></td>
      <td><?= $personne ['email'] ?></td>
      <td><?= $personne ['date_creation'] ?></td>
    </tr>

        <?php endforeach; ?>

  </tbody>
</table>


<table class="table">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">contact_id</th>
      <th scope="col">numero</th>
      <th scope="col">type</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($telephones as $telephone) : ?>
    <tr>
      <th scope="row"><?= $telephone ['id'] ?></th>
      <td><?= $telephone ['contact_id'] ?></td>
      <td><?= $telephone ['numero'] ?></td>
      <td><?= $telephone ['type'] ?></td>
    </tr>

        <?php endforeach; ?>
        
  </tbody>
</table>
<table class="table" table-striped>
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">contact_id</th>
      <th scope="col">rue</th>
      <th scope="col">Ville</th>
      <th scope="col">code_postal</th>
      <th scope="col">type</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($adresses as $adress) : ?>
    <tr>
      <th scope="row"><?= $adress ['id'] ?></th>
      <td><?= $adress ['contact_id'] ?></td>
      <td><?= $adress ['rue'] ?></td>
      <td><?= $adress ['ville'] ?></td>
      <td><?= $adress ['code_postal'] ?></td>
      <td><?= $adress ['type'] ?></td>

    </tr>

        <?php endforeach; ?>
        
  </tbody>
</table>

<hr>
<hr>
<hr>
<form action="save_contact.php" method="POST">

    <h2>Nouveau Contact</h2>

     <input type="text" name="nom" placeholder="nom" required><br><br>
     <input type="text" name="prenom" placeholder="prenom" required><br><br>
   <input type="email" placeholder="email" name="email"><br><br>

    <h3>Téléphones</h3>
    <div id="telephones_conteneur">
        <div>
            <input type="text" name="telephone_numero[]" placeholder="Numéro">
            <select name="telephone_type[]">
                <option>Mobile</option>
                <option>Fixe</option>
                <option>Travail</option>
            </select>
        </div>
    </div>
    <button id="ajout_numero" type="button" onclick="addPhone()">+ Ajouter un téléphone</button>
    
    <h3>Adresses</h3>
    <div id="adresses">
        <div>
           <input  type="text" placeholder="rue" name="adresse_rue[]">
           <input type="text" placeholder="Ville" name="adresse_ville[]">
             <input type="text" placeholder="code postal" name="adresse_cp[]">
            <select name="adresse_type[]">
                <option>Domicile</option>
                <option>Travail</option>
            </select>
        </div>
    </div>

    <button id="ajout_adress"  type="button" onclick="addAddress()">+ Ajouter une adresse</button>

    <br><br>
    <button type="submit">Créer le contact</button> <button>Annuler</button>
</form>
<script>
let telephone_conteneur = document.querySelector('#telephones_conteneur');
let ajout_numero = document.querySelector('#ajout_numero');

 ajout_numero.addEventListener('click', function(e){
   e.preventDefault();
          let new_div = document.createElement('div');
          new_div.innerHTML =`    <div id="telephones_conteneur">
                        <div>
                    <input type="text" name="telephone_numero[]" placeholder="Numéro">
                    <select name="telephone_type[]">
                   <option>Mobile</option>
                   <option>Fixe</option>
                    <option>Travail</option>
                    </select>
                </div>
            </div>0
            
 `;
 telephone_conteneur.appendChild(new_div);
})

let adress_cont = document.querySelector('#adresses');
let ajouter_adress = document.querySelector('#ajout_adress');

ajouter_adress.addEventListener('click',function(e){
  e.preventDefault();
let new_div = document.createElement('div');
new_div.innerHTML = `    <div id="adresses">
        <div>
           <input  type="text" placeholder="rue" name="adresse_rue[]">
           <input type="text" placeholder="Ville" name="adresse_ville[]">
             <input type="text" placeholder="code postal" name="adresse_cp[]">
            <select name="adresse_type[]">
                <option>Domicile</option>
                <option>Travail</option>
            </select>
        </div>
    </div>
`;
adress_cont.appendChild(new_div);

})
</script>
<?php require('parciale/footer.php') ?>

</html>