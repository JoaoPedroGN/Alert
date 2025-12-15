//var isEmail = /\w+(\.{1}\w+)*@[a-zA-Z]+(\.[a-zA-Z]+)+/;

document.addEventListener('mouseover', function(mouse){
    if(mouse.target.attributes.id = "statusInfo"){
        if(mouse.target.attributes.id.value == "statusInfo"){
            var color = mouse.target.firstChild.style.backgroundColor;
            document.documentElement.style.setProperty("--bgcolor", color);
        }
    }
});

var arr = document.getElementById("alertas").getElementsByTagName("form");
var inputs = new Array(arr.length);
var textareas = new Array(arr.length);

for(var i = 0; i < arr.length; i++){
    inputs[i] = arr[i].getElementsByTagName("input");
    textareas[i] = arr[i].getElementsByTagName("textarea");
}

for(var i = 0; i < inputs.length; i++){
    for(var j = 0; j < inputs[i].length; j++){
        if(inputs[i][j].type != "checkbox"){
            inputs[i][j].addEventListener('input', statusUpdate,false);
        }
    }
    textareas[i][0].addEventListener('input', statusUpdate,false);
}
    
function statusUpdate(event){
    var element = event.target;
    console.log("esse(a)", element.tagName, "foi alterado");
    var fieldset = getParent(element, "FIELDSET");
    var status = fieldset.firstChild;
    status.dataset.status = "update";
    status.firstChild.style.backgroundColor = "Gold";
    status.lastChild.innerHTML = "Não salvo";
    var done = document.getElementById(fieldset.parentElement.id+"submit");
    done.disabled = false;
}

function reset(){
    console.log("função");
}

function getParent(element, tagName){
    var i = false;
    var parent = element;
    while(!i){
        parent = parent.parentElement;
        if(parent.tagName == tagName || parent.tagName == "BODY"){
            i = true;
            if(parent.tagName == "BODY"){
                console.log("Não há parentesco");
                return null;
            }
        }
    }
    return parent;
}

function auto() {
    var date = new Date();
    if(date.getHours() > 8 && date.getHours() < 18){
        document.getElementById("invertColor").checked = true;
        invertColor();
    }
}

function invertColor() { 
    var invert = document.getElementById("invertColor").checked;

    if(invert){
        document.documentElement.style.setProperty("--defaultBGColor", "#bdbdbd");
        document.documentElement.style.setProperty("--defaultElementBGColor", "#FFFFFF");
        document.documentElement.style.setProperty("--defaultSubElementBGColor", "#d4d4d4");

        document.documentElement.style.setProperty("--defaultColor", "#353535");

    }
    else{
        document.documentElement.style.setProperty("--defaultBGColor", "#2c2c2c");
        document.documentElement.style.setProperty("--defaultElementBGColor", "#424242");
        document.documentElement.style.setProperty("--defaultSubElementBGColor", "#6d6d6d");
        document.documentElement.style.setProperty("--defaultColor", "#FFFFFF");
    }
}

function openDesc(id) {
    var element = document.getElementById(id);
    element.setAttribute('id', 'descToggle');
    var btn = document.getElementById("descToggle").nextElementSibling.nextElementSibling;


    var desc = element.nextElementSibling;
    desc.setAttribute("onmouseleave", "closeDesc()");

    desc.style.animationDirection = "normal";
    desc.classList.add("descAnim");
    desc.style.animationPlayState = "running";

    btn.style.animationDirection = "normal";
    btn.classList.add("descBtnAnim");
    btn.style.animationPlayState = "running";
    btn.style.zIndex = "2";

    setTimeout(function(){    
        desc.classList.remove("descAnim");
        btn.classList.remove("descBtnAnim");
    }, 500);
}

function closeDesc(){
    var element = document.getElementById('descToggle')
    element.checked = false;
    var btn = document.getElementById("descToggle").nextElementSibling.nextElementSibling;

    var desc = element.nextElementSibling;
    desc.removeAttribute("onmouseleave");

    desc.style.animationDirection = "reverse";
    desc.classList.add("descAnim");
    desc.style.animationPlayState = "running";

    btn.style.animationDirection = "reverse";
    btn.classList.add("descBtnAnim");
    btn.style.animationPlayState = "running";


    setTimeout(() => {
        desc.classList.remove("descAnim");
        btn.classList.remove("descBtnAnim");
        if(!element.checked){
            btn.style.zIndex = "0";
        }

    }, 500);

    element.setAttribute('id', element.parentElement.parentElement.parentElement.id+"ck");

}

/*var formNum = 1;

function novoAlerta() {
    var date = minDate();
    var form = document.createElement("form");
    form.setAttribute('id', 'alerta'+formNum+'');
    form.setAttribute('method', 'POST');

    form.innerHTML = '<fieldset><div class="statusInfo"><div id="status" class="status" style="background-color: gold;"><div>Não salvo</div></div></div><input type="text" placeholder="Nome" name="nome"><label class="descContainer"><input id="alerta'+formNum+'ck" class="descToggle" type="checkbox" onchange="openDesc(this.id)"><div class="desc"><div><textarea name="descricao" maxlength="180" placeholder="brief description of 180 characters"></textarea></div></div><div class="descBtn"><p>Description</p></div></label><input type="date" name="embarque"><input type="date" name ="desembarque" min="'+date+'"><div class="actions"><button id="alerta'+formNum+'submit" class="done" type="button" onclick="send(this.id)">V</button><div class="caution"><div class="cautionBtns"><button class="reset" type="reset">O</button><div class="deleteContainer"><div class="sure"><nobr>sure</nobr></div><button class="delete" type="button" onclick="excluirAlerta()">X</button></div></div><div class="pivot"></div></div></div></fieldset>'
    form.style.display = "none";
    document.getElementById("alertas").append(form);
    $(form).slideDown();
    formNum++;
}*/

function minDate() { //data minima de desembarque maior que a data atual
    var date = new Date();
    var dateStr = date.getFullYear() + "-";
    
    if((date.getMonth()+1).toString.length = 1){
        dateStr += "0"+(date.getMonth()+1) + "-";
    }
    else {
        dateStr += date.getMonth() + "-";
    }

    if(date.getHours() < 6) {
        if(date.getHours() >= 5){
            if(date.getMinutes() >= 30){
                dateStr += (date.getDate()+1)+"";
            }
            else {
                dateStr += date.getDate()+"";
            }
        }
        else {
            dateStr += date.getDate()+"";
        }
    }
    else {
        dateStr += (date.getDate()+1)+"";
    }

    return dateStr;
}

function excluirAlerta() {
    var excluir = getParent(document.activeElement, "FORM");
    $(excluir).slideUp("", function(){
        excluir.firstChild.firstChild.dataset.status  = "delete";
        send(excluir.id);
        excluir.remove();
    });
}

function send(element){
    var frm = document.getElementById(element.replace("submit", ""));
    var status = frm.firstChild.firstChild;
    var id = status.firstChild;
    var serie = 'id='+frm.id.replace("alerta","")+'&'+$("#"+frm.id).serialize();
    var valid = serie.replaceAll(/\w+[=]/g, "").split("&");
    var required = frm.firstChild.firstChild.lastChild;

    if(valid[1] == "" || valid[3] == "" || valid[4] == ""){
        required.classList.add("required");

        id.style = "width: 50%;height: 50%;top: 25%;left: 25%;";

        required.innerHTML = '<strong>Atenção</strong><p>Preencha os campos</p>';
        setTimeout(function(){
            required.style.opacity = "1";

        }, 10);
        frm.onclick = function(){
            required.style.opacity = "0";
        };
        setTimeout(function(){
            required.style.opacity = "0";
            setTimeout(function(){
                id.style = "background-color: gold;";

                required.style = "";
                required.classList.remove("required");
                required.innerHTML = 'Não salvo';    
            },200);
        }, 3000);
    }
    else{    
        status = status.dataset.status;
    
        $.ajax({
            type: frm.attributes.method.value,
            url: ''+status+'.php',
            data: serie,
            success: function (data) {
                //$('#response').html(data);
                //console.log(data);
                required.innerHTML = "Alerta salvo!";
                id.style.backgroundColor = 'green';
            }, error: function(jqXHR, textStatus, errorThrown){
                if(errorThrown == ""){
                    required.innerHTML = "O erro não pode ser definido";
                }else{
                    required.innerHTML = "<strong>Error:</strong> "+errorThrown;
                }
                console.log(" The following error occured: "+ textStatus, errorThrown);
                id.style.backgroundColor = 'red';
            }
        });
    }
}