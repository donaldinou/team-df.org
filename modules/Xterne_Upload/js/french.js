// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//

function highlight(field) {
        field.focus();
        field.select();
}

function favorites(){
if(document.all)
window.external.AddFavorite(url,title)
}

function disableme (what) {
    what = document.getElementById(what);
    what.disabled = true;
    what.value="Veuillez patienter...";
}

var buttonname = '"Parcourir..."';
function showoptions(what) {
var ext = what.value.substr(what.value.length - 3,3).toLowerCase();
switch (ext) {
case 'jpg':
case 'peg':
case 'png':
case 'gif':
case 'bmp':
case 'tif':
case 'iff':
show('resizeoptions');
hide('filetypeerror');
document.getElementById('butan').disabled=false;
document.getElementById('butan').value='Envoyer';
break;
case 'swf':
hide('resizeoptions');
hide('filetypeerror');
document.getElementById('butan').disabled=false;
document.getElementById('butan').value='Envoyer';
break;
case '':
document.getElementById('butan').disabled=true;
document.getElementById('butan').value=buttonname;
default:
hide('resizeoptions');
show('filetypeerror');
document.getElementById('butan').disabled=true;
document.getElementById('butan').value='Mauvais type de fichiers';
break;
}
}

function toggleuploadmode(mode) 
{
    document.getElementById('butan').value = 'Envoyer';
    document.getElementById('butan').disabled = false;
    document.getElementById('toggle'+mode).checked = true;

    switch (mode)
    {
        case 0:
            show('upfile', 'block');
            hide('upurl');
            hide('upvideo');
            hide('upflash');
            show('resizeoptions');
            show('regtags');
            show('butan_wrap');
            document.getElementById('upform').action='http://www.imageshack.us/';
            show('butan');
            hide('swfbutan');
            hide('recorder');
            show('filetypeallowed');
            hide('pipebytes');
            break;
        case 1:
            hide('upfile');
            hide('upvideo');
            hide('upflash');
            show('upurl', 'block');
            show('resizeoptions');
            show('regtags');
            show('butan_wrap');
            show('butan');
            hide('swfbutan');
            document.getElementById('upform').action='http://www.imageshack.us/transload.php';
            hide('recorder');
            show('filetypeallowed');
            hide('pipebytes');
            break;
        case 2:
            hide('upfile');
            hide('upurl');
            hide('upflash');
            show('upvideo', 'block');
            hide('resizeoptions');
            hide('regtags');
            show('butan');
            show('butan_wrap');
            hide('swfbutan');
            hide('recorder');
            show('filetypeallowed');
            hide('pipebytes');
            break;
        case 3:
            hide('upfile');
            hide('upurl');
            hide('upvideo');
            show('upflash', 'block');
            show('resizeoptions');
            show('regtags');
            hide('butan');
            hide('butan_wrap');
            show('swfbutan');
            hide('recorder');
            show('filetypeallowed');
            hide('pipebytes');
            break;
        case 4:
            hide('upfile', 'block');
            hide('upurl');
            hide('upvideo');
            hide('upflash');
            hide('resizeoptions');
            hide('regtags');
            hide('butan_wrap');
            document.getElementById('upform').action='http://www.imageshack.us/';
            hide('butan');
            hide('swfbutan');
            show('recorder');
            hide('filetypeallowed');
            hide('pipebytes');
            break;
        case 5:
            hide('upfile');
            hide('upurl');
            hide('upvideo');
            hide('upflash');
            hide('resizeoptions');
            hide('regtags');
            hide('butan_wrap');
            hide('butan');
            hide('swfbutan');
            hide('recorder');
            hide('filetypeallowed');
            show('pipebytes');
            var src = document.getElementById('fpb').src;
            if (src.indexOf('javascript') >= 0)
                document.getElementById('fpb').src = 'http://imshk.pipebytes.com/imageshack.php';
            break;


    }
}
function toggleuploadmode2(file) {
    if (file) {
        show('upfile');
        hide('upzip');
        document.getElementById('upform').action='http://imageshack.us/index.php';
    } else {
        hide('upfile');
        show('upzip');
        document.getElementById('upform').action='http://imageshack.us/ie.php';
    }
}

function focusfield(fl) {
    if (fl.value=="Coller le lien de l'image ici") {
        fl.value='';
        fl.style.color='black';
    }
}

function checkemail()
{
    var e_obj = document.getElementById('email');
    if (!e_obj)
    {
        disableme('butan'); 
        return true;
    }
    var email = e_obj.value;
    if (email.length == 0)
    {
        disableme('butan'); 
        return true;
    }
    var filter  = /^[^@]+@(([a-zA-Z0-9\-])+\.)+([a-zA-Z]{2,4})+$/;
    {
        var ret = filter.test(email);
        if (ret)
            disableme('butan'); 
        else
            alert('Entrer une adresse Mail valide');
        return ret;
    }
}

function opentags()
{
    show('addtags');
    show('addtagsdesc');
    hide('at1');
}

function openemail()
{
    show('autoreg');
    show('autoregdesc');
    hide('at1');
}

function show(id, type)
{
    var o = document.getElementById(id);
    if (o)
        o.style.display = type || '';
}

function hide(id)
{
    var o = document.getElementById(id);
    if (o)
        o.style.display = 'none';
}

function uploadstart()
{
    var o = document.getElementById('uploader');
    var ctrl = document.getElementById('email');
    if (ctrl)
    {
        o.SetVariable('email', ctrl.value);
        document.getElementById('hideregister').value = ctrl.value != '' ? 'yes' : '';
    }
    ctrl = document.getElementById('tags');
    if (ctrl)
        o.SetVariable('tags', ctrl.value);
    ctrl = document.getElementById('optimage');
    if (ctrl)
        o.SetVariable('optimage', ctrl.checked ? '1' : '');
    ctrl = document.getElementById('optsize');
    if (ctrl)
        o.SetVariable('optsize', ctrl.options[ctrl.selectedIndex].value);
    ctrl = document.getElementById('rembar');
    if (ctrl)
        o.SetVariable('rembar', ctrl.checked ? '1' : '');
    var c = get_cookie('myimages');
    if (c && c != '')
        o.SetVariable('cookie', c);
    else
        o.SetVariable('cookie', '');
    o.SetVariable('go', '1');
}

function uploadcomplete(args)
{
    var tokens = args.split(',');
    var o = document.getElementById('swfpostcontainer');
    o.innerHTML = '';
    var counter = 0;
    for (var i = 0; i < tokens.length; ++i)
    {
        var parts = tokens[i].split('/');
        if (parts.length != 3)
            continue;
        o.innerHTML += '<input type="hidden" name="id[]" value="' + tokens[i] + '"/>';
        counter++;
    }
    if (counter == 0)
    {
        alert('Aucun fichier n\'a été uploadé');
    }
    else
    {
        var c = get_cookie('myimages');
        if (c && c != '')
            location.href = 'http://my.imageshack.us/v_images.php';
        else
            document.getElementById('swfpostform').submit();
    }
}