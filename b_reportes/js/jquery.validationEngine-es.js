

(function($) {
    $.fn.validationEngineLanguage = function() {};
    $.validationEngineLanguage = {
        newLang: function() {
            $.validationEngineLanguage.allRules = 	{"required":{    			// Add your regex rules here, you can take telephone as an example
                "regex":"none",
                "alertText":"* Este campo es requerido",
                "alertTextCheckboxMultiple":"* Por favor selecione una opción",
                "alertTextCheckboxe":"* Este selector es requerido"},
                "length":{
                    "regex":"none",
                    "alertText":"*Entre ",
                    "alertText2":" y ",
                    "alertText3": " Caracteres permitidos"},
                "maxCheckbox":{
                    "regex":"none",
                    "alertText":"* Checks allowed Exceeded"},
                "minCheckbox":{
                    "regex":"none",
                    "alertText":"* Por favor selecione ",
                    "alertText2":" options"},
                "confirm":{
                    "regex":"none",
                    "alertText":"* El campo no coninciden"},
                "telephone":{
                    "regex":"/^[0-9\-\(\)\ ]+$/",
                    "alertText":"* Invalido numero telefonico"},
                "hora":{
                    "regex":"/^([0-1][0-9]|[2][0-3]):([0-5][0-9])$/",
                    "alertText":"* Hora Invalidad"},
                "email":{
                    "regex":"/^[a-zA-Z0-9_\.\-]+\@([a-zA-Z0-9\-]+\.)+[a-zA-Z0-9]{2,4}$/",
                    "alertText":"* Invalido correo electronico"},
                "date":{
                    "regex":"/^[0-9]{4}\-\[0-9]{1,2}\-\[0-9]{1,2}$/",
                    "alertText":"* Fecha invalidad AAAA-MM-DD"},
                "onlyNumber":{
                    "regex":"/^[0-9]*\.?[0-9]+$/",
                    "alertText":"* Solamente numeros"},
                "Number10":{
                    "regex":"/^(1|[2-9]|10)$/",
                    "alertText":"* Solamente numeros del 1 al 10"},
                "Solo100":{
                    "regex":"/^(100)$/",
                    "alertText":"* Solamente el numero 100"},
                "noSpecialCaracters":{
                    "regex":"/^[0-9a-zA-Z]+$/",
                    "alertText":"* Caractesres especiales no son permitidos"},
                "past": {
                    "regex": "none",
                    "alertText": "* Fecha anterior a "    },
                "future": {
                    "regex": "none",
                    "alertText": "* Fecha posterior a "   },
                "ajaxUser":{
                    "file":"validateUser.php",
                    "extraData":"name=eric",
                    "alertTextOk":"* This user is available",
                    "alertTextLoad":"* Loading, please wait",
                    "alertText":"* This user is already taken"},
                "ajaxName":{
                    "file":"validateUser.php",
                    "alertText":"* This name is already taken",
                    "alertTextOk":"* This name is available",
                    "alertTextLoad":"* Loading, please wait"},
                "onlyLetter":{
                    "regex":"/^[a-zA-Z\ \']+$/",
                    "alertText":"* Letters only"},
                "validate2fields":{
                    "nname":"validate2fields",
                    "alertText":"* Este selector es requerido "},
                "relacionado":{
                    "regex": "none",
                    "nname":"relacionado",
                    "alertText":"* Este selector es requerido "},
                "diferentes":{
                    "regex": "none",
                    "nname":"diferentes",
                    "alertText":"* Este campo debe ser diferente "},
                "validatefechavigencia":{
                    "nname":"validatefechavigencia",
                    "alertText":"* Verificar la vigencia"}
            }

        }
    }
})(jQuery);

$(document).ready(function() {
    $.validationEngineLanguage.newLang()
});



