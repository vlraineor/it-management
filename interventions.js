const boutonAjout = document.querySelector(".add-btn");
const popup = document.getElementById("interventionForm");
const fermerBtn = document.getElementById("fermerForm");

boutonAjout.addEventListener("click", () => {
  popup.style.display = "block";
});

fermerBtn.addEventListener("click", () => {
  popup.style.display = "none";
});

document.getElementById("formAjout").addEventListener("submit", function (e) {
  e.preventDefault();
  const form = e.target;
  const int_type = form.int_type.value;
  const equipement = form.equipement.value;
  const marque = form.marque.value;
  const code = form.code.value;
  const dept = form.departement.value;

  const table = document.querySelector("#tableInterventions tbody");

  const ligne = document.createElement("tr");
  ligne.innerHTML = `
      <td>${type}</td>
      <td>${equipement}</td>
      <td>${marque}</td>
      <td>${code}</td>
      <td>${dept}</td>
      <td>
        <button class="edit-btn">Modifier</button>
        <button class="delete-btn">Supprimer</button>
      </td>
    `;

  // Supprimer
  ligne.querySelector(".delete-btn").addEventListener("click", () => {
    ligne.remove();
  });

  // Modifier
  ligne.querySelector(".edit-btn").addEventListener("click", () => {
    activerEditionLigne(ligne);
  });

  table.appendChild(ligne);

  form.reset();
  popup.style.display = "none";
});

function activerEditionLigne(row) {
  const cells = row.querySelectorAll("td");
  const values = [...cells].slice(0, 5).map((td) => td.textContent);

  // Remplace les cellules par des inputs
  for (let i = 0; i < 5; i++) {
    cells[i].innerHTML = `<input type="text" value="${values[i]}" />`;
  }

  // Actions
  const actionsCell = cells[5];
  actionsCell.innerHTML = `
      <button class="save-btn">Enregistrer</button>
      <button class="cancel-btn">Annuler</button>
    `;

  // Valider modification
  actionsCell.querySelector(".save-btn").addEventListener("click", () => {
    for (let i = 0; i < 5; i++) {
      const newVal = cells[i].querySelector("input").value;
      cells[i].textContent = newVal;
    }
    actionsCell.innerHTML = `
        <button class="edit-btn">Modifier</button>
        <button class="delete-btn">Supprimer</button>
      `;

    // Réactiver les événements
    actionsCell.querySelector(".delete-btn").addEventListener("click", () => {
      row.remove();
    });
    actionsCell.querySelector(".edit-btn").addEventListener("click", () => {
      activerEditionLigne(row);
    });
  });

  // Annuler modification
  actionsCell.querySelector(".cancel-btn").addEventListener("click", () => {
    for (let i = 0; i < 5; i++) {
      cells[i].textContent = values[i];
    }
    actionsCell.innerHTML = `
        <button class="edit-btn">Modifier</button>
        <button class="delete-btn">Supprimer</button>
      `;
    actionsCell.querySelector(".delete-btn").addEventListener("click", () => {
      row.remove();
    });
    actionsCell.querySelector(".edit-btn").addEventListener("click", () => {
      activerEditionLigne(row);
    });
  });
}
 document.getElementById("calendarForm").addEventListener("submit", function(event) {
      
      const technician = document.getElementById("technician").value.trim();
      const startDate = document.getElementById("startDate").value;
      const endDate = document.getElementById("endDate").value;

      if (!technician || !startDate || !endDate) {
        alert("Please fill all fields.");
        return;
      }

      if (endDate < startDate) {
        alert("End date cannot be before start date.");
        return;
      }

      const now = new Date();
      const timeRecorded = now.toLocaleString();

      const table = document.getElementById("interventionTable").querySelector("tbody");
      const newRow = table.insertRow();

      newRow.insertCell(0).innerText = technician;
      newRow.insertCell(1).innerText = startDate;
      newRow.insertCell(2).innerText = endDate;
      newRow.insertCell(3).innerText = timeRecorded;

      // Add delete button
      const deleteCell = newRow.insertCell(4);
      const deleteBtn = document.createElement("button");
      deleteBtn.innerText = "Delete";
      deleteBtn.className = "delete-btn";
      deleteBtn.onclick = function () {
        table.deleteRow(newRow.rowIndex - 1); 
      };
      deleteCell.appendChild(deleteBtn);

      document.getElementById("interventionForm").reset();
    });
