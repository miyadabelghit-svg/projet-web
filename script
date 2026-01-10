document.addEventListener("DOMContentLoaded", () => {
  console.log("js est connecte");
  initOrderForm();
});

function initOrderForm() {
  const form = document.getElementById("orderForm");
  if (!form) return;

  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const name = form.name.value.trim();
    const phone = form.phone.value.trim();
    const quantity = form.quantity.value;
    const cafe = form.cafe.value.trim();
    const address = form.address.value.trim();

    if (!name || !phone || !quantity || !cafe || !address) {
      showAlert("Veuillez remplir tous les champs!");
      return;
    }

    if (!/^\d{10}$/.test(phone)) {
      showAlert("La numero de telephone doit comporter exactement 10 chiffres");
      return;
    }

    const orderData = { name, phone, quantity, cafe, address };

    console.log("java script est connecte", orderData);

    fetch("server.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(orderData)
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showAlert("La commande a ete enregistree avec success");
          form.reset();
        } else {
          showAlert("L'inscription de la commande a echoue " + data.message);
        }
      })
      .catch(err => {
        console.error(err);
        showAlert("La commande a bien ete recue");
      });
      
  });
}

function showAlert(message) {
  const alertBox = document.getElementById("customAlert");
  const alertMsg = document.getElementById("alertMessage");
  alertMsg.textContent = message;
  alertBox.style.display = "block";
}

function closeAlert() {
  document.getElementById("customAlert").style.display = "none";
}
