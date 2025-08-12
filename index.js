function openForm() {
  document.getElementById("formModal").style.display = "flex";
}

function closeForm() {
  document.getElementById("formModal").style.display = "none";
}

function ajouterLigne() {
  let nom = document.getElementById("nom").value;
  let marque = document.getElementById("marque").value;
  let modele = document.getElementById("modele").value;
  let numero = document.getElementById("numero").value;
  let statut = document.getElementById("statut").value;
  let departement = document.getElementById("departement").value;
  let utilisateur = document.getElementById("utilisateur").value;

  let tbody = document.getElementById("equipement-body");
  let tr = document.createElement("tr");

  tr.innerHTML = `
        <td>${nom}</td>
        <td>${marque}</td>
        <td>${modele}</td>
        <td>${numero}</td>
        <td><span class="status in-service">${statut}</span></td>
        <td>${departement}</td>
        <td>${utilisateur}</td>
        <td class="actions">✏️ 🗑️</td>
      `;

  tbody.appendChild(tr);
  closeForm();
}

let ligneEnCours = null;

function openForm() {
  document.getElementById("formModal").style.display = "flex";
}

function closeForm() {
  document.getElementById("formModal").style.display = "none";
  document.getElementById("nom").value = "";
  document.getElementById("marque").value = "";
  document.getElementById("modele").value = "";
  document.getElementById("numero").value = "";
  document.getElementById("statut").value = "";
  document.getElementById("departement").value = "";
  document.getElementById("utilisateur").value = "";

  ligneEnCours = null;
  const btn = document.getElementById("btn-action");
  btn.textContent = "Ajouter";
  btn.onclick = ajouterLigne;
}

function ajouterLigne() {
  const nom = document.getElementById("nom").value;
  const marque = document.getElementById("marque").value;
  const modele = document.getElementById("modele").value;
  const numero = document.getElementById("numero").value;
  const statut = document.getElementById("statut").value;
  const departement = document.getElementById("departement").value;
  const utilisateur = document.getElementById("utilisateur").value;

  const table = document.getElementById("equipement-body");
  const row = table.insertRow();

  row.innerHTML = `
        <td>${nom}</td>
        <td>${marque}</td>
        <td>${modele}</td>
        <td>${numero}</td>
        <td>${statut}</td>
        <td>${departement}</td>
        <td>${utilisateur}</td>
        <td>
          <span style="cursor:pointer; margin-right:10px;" onclick="modifierLigne(this)">✏️</span>
          <span style="cursor:pointer;" onclick="supprimerLigne(this)">🗑️</span>
        </td>
      `;

  closeForm();
}

function modifierLigne(el) {
  ligneEnCours = el.parentNode.parentNode;

  document.getElementById("nom").value = ligneEnCours.cells[0].innerText;
  document.getElementById("marque").value = ligneEnCours.cells[1].innerText;
  document.getElementById("modele").value = ligneEnCours.cells[2].innerText;
  document.getElementById("numero").value = ligneEnCours.cells[3].innerText;
  document.getElementById("statut").value = ligneEnCours.cells[4].innerText;
  document.getElementById("departement").value =
    ligneEnCours.cells[5].innerText;
  document.getElementById("utilisateur").value =
    ligneEnCours.cells[6].innerText;

  document.getElementById("formModal").style.display = "flex";
  const btn = document.getElementById("btn-action");
  btn.textContent = "Mettre à jour";
  btn.onclick = mettreAJourLigne;
}

function mettreAJourLigne() {
  if (ligneEnCours) {
    ligneEnCours.cells[0].innerText = document.getElementById("nom").value;
    ligneEnCours.cells[1].innerText = document.getElementById("marque").value;
    ligneEnCours.cells[2].innerText = document.getElementById("modele").value;
    ligneEnCours.cells[3].innerText = document.getElementById("numero").value;
    ligneEnCours.cells[4].innerText = document.getElementById("statut").value;
    ligneEnCours.cells[5].innerText =
      document.getElementById("departement").value;
    ligneEnCours.cells[6].innerText =
      document.getElementById("utilisateur").value;

    ligneEnCours = null;
    closeForm();
  }
}

function supprimerLigne(el) {
  if (confirm("Voulez-vous vraiment supprimer cette ligne ?")) {
    el.parentNode.parentNode.remove();
  }
}
