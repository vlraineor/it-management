function openForm() {
  document.getElementById("formModal").style.display = "flex";
}

function closeForm() {
  document.getElementById("formModal").style.display = "none";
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
      <span style="cursor: pointer; margin-right: 10px;" onclick="modifierLigne(this)">✏️</span>
      <span style="cursor: pointer;" onclick="supprimerLigne(this)">🗑️</span>
    </td>
  `;

  closeForm();
}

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
