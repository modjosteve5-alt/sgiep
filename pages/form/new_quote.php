<?php
// pages/form/new_quote.php
// Formulaire minimal pour créer un devis avec multiplicateur
?>
<div class="container">
  <h2>Créer un devis</h2>
  <form method="post" action="?action=create_quote">
    <div>
      <label>Client (ID)</label>
      <input name="contact_id" type="text" />
    </div>

    <div id="lines">
      <div class="line">
        <input name="lines[0][product]" placeholder="Produit" />
        <input name="lines[0][unit_price]" placeholder="Prix unitaire" type="number" step="0.01" />
        <input name="lines[0][quantity]" placeholder="Quantité" type="number" value="1" />
        <select name="lines[0][multiplier_type]">
          <option value="none">Aucun</option>
          <option value="days">Jours</option>
          <option value="participants">Participants</option>
          <option value="custom">Personnalisé</option>
        </select>
        <input name="lines[0][multiplier_value]" placeholder="Multiplicateur (ex: 1, 2)" />
      </div>
    </div>

    <button type="button" onclick="addLine()" class="btn">Ajouter ligne</button>
    <button type="submit" class="btn">Créer</button>
  </form>
</div>

<script>
let idx = 1;
function addLine(){
  const div = document.createElement('div');
  div.className='line';
  div.innerHTML = `
    <input name="lines[${idx}][product]" placeholder="Produit" />
    <input name="lines[${idx}][unit_price]" placeholder="Prix unitaire" type="number" step="0.01" />
    <input name="lines[${idx}][quantity]" placeholder="Quantité" type="number" value="1" />
    <select name="lines[${idx}][multiplier_type]">
      <option value="none">Aucun</option>
      <option value="days">Jours</option>
      <option value="participants">Participants</option>
      <option value="custom">Personnalisé</option>
    </select>
    <input name="lines[${idx}][multiplier_value]" placeholder="Multiplicateur (ex: 1, 2)" />`;
  document.getElementById('lines').appendChild(div);
  idx++;
}
</script>
