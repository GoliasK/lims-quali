// Get the form data
const cliente = document.getElementById("clienteInput").value;
const amostra = document.getElementById("amostraInput").value;
const material = document.getElementById("materialInput").value;
const numOs = document.getElementById("numOsInput").value;
const analiseMetal = document.getElementById("analiseMetalInput").value;
const analiseQuimica = document.getElementById("analiseQuimicaInput").value;
const prioridade = document.getElementById("prioridadeSelect").value;
const tecnico = document.getElementById("tecnicoInput").value;

// Create an object with the form data
const dadosFormulario = {
    cliente,
    amostra,
    material,
    num_os: numOs,
    analise_metalografica: analiseMetal,
    analise_quimica: analiseQuimica,
    prioridade,
    tecnico_responsavel: tecnico
};

// Convert the object to JSON
const dadosJson = JSON.stringify(dadosFormulario);

// Send the data to the server using the Fetch API
fetch("ponte.php")
.then(response => {
    if (!response.ok) {
        throw new Error("HTTP error " + response.status);
    }
    return response.json();
})
.then(data => {
    // Handle the response from the server
    console.log("Server response:", data);
})
.catch(error => {
    // Handle any errors
    console.error("Error:", error);
});