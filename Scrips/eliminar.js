function confirmacion(e){

    if (confirm("¿Deseas Eliminar el Usuario?")){

        return true;
    }else{

        e.preventDefault();
    }
}
    let linkDelete = document.querySelectorAll(".link_delete");

    for(var i = 0; i< linkDelete.length; i++){

        linkDelete[i].addEventListener('click', confirmacion);

    }