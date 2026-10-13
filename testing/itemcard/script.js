let alle_items = [
        {"naam": "Babongo Imanzi", "image":"image.png", "functie":"accountmanager"},
        {"naam": "Herman Schultz", "image":"image.png", "functie":"Logistiek Planner"},
        {"naam": "Lara Croft", "image":"image.png", "functie":"Fleet Manager"},
        {"naam": "Mario", "image":"image.png", "functie":"Plumber"},
        {"naam":"Jan de Vries","image":"image.png","functie":"Magazijnmedewerker"},
        {"naam":"Sanne Jansen","image":"image.png","functie":"Orderpicker"},
        {"naam":"Peter van Dijk","image":"image.png","functie":"Heftruckchauffeur"},
        {"naam":"Laura Bakker","image":"image.png","functie":"Transportcoördinator"},
        {"naam":"Tom Smit","image":"image.png","functie":"Supply Chain Analist"},
    ];


for(let i = 0; i < alle_items.length; i++){

    let item_div = document.createElement("div");
    item_div.classList.add("item_div");

    let item_naam = document.createElement("h4");
    item_naam.innerText = alle_items[i].naam;
    item_div.appendChild(item_naam);

    let item_image = document.createElement("img");
    item_image.src = alle_items[i].image;
    item_image.alt = alle_items[i].naam;
    item_div.appendChild(item_image);

    document.getElementById("item-grid").appendChild(item_div);
}