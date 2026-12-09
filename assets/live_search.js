//Hämta HTML-element
console.log("Live search är igång!");
const searchInput = document.getElementById("word");
const results = document.getElementById("res");

//Lyssna efter inmatning
searchInput.onkeyup = function(){
    const word = searchInput.value.trim();

    //Hämta och kontrollera söksträngen
    if(word.length < 2){
        results.innerHTML = "";
        return;
    }
    //Skicka AJAX-förfrågan
    fetch("?ajax=1&word=" + encodeURIComponent(word))
    .then(response => response.json())
    
    
    //Ta emot sökresultat
    .then(data => {
        //Visa sökresultat
        results.innerHTML = "";
        

        data.forEach(item => {
            const li = document.createElement("li");
            const link = document.createElement("a");

            link.textContent = item.ord;
            link.href = "word.php?id=" + item.ord_id;

            li.appendChild(link);
            results.appendChild(li);
        });
    })
    
    //Felhantering
    .catch(error => {
        console.error("Fel vid inmatning av sökreslutat:", error);
    });
};

// Visa sökhistorik när sökfältet markeras
searchInput.onfocus = function() {

    if (searchInput.value.trim().length === 0) {

        fetch("?history=1")
        .then(response => response.json())
        .then(data => {

            results.innerHTML = "";

            data.forEach(item => {

                const li = document.createElement("li");
                const link = document.createElement("a");

                link.textContent = item.ord;
                link.href = "word.php?id=" + item.ord_id;

                li.appendChild(link);
                results.appendChild(li);
            });
        });
    }
};











