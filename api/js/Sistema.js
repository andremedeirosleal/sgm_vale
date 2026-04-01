if (typeof jQuery === "undefined") {
    throw new Error("jQuery plugins need to be before this file");
}
const API_URL = window.location.protocol+"//"+window.location.hostname+"/sgm/api/index.php?cmd={0}";
var Browser = null;
/**
 * Faz uma requisição para o servidor e retorna um html
 * @param {string} URL Caminho no servidor
 * @param {function} ONDONE Função a ser executada após o término da requisição
 * @param {boolean} ASYNC Determina se a excução vai ser síncrona ou assíncrona
 * @returns {string} string
 */
const ajaxRequestHTML = function(URL, ONDONE, ASYNC) {
    if (ASYNC === undefined) ASYNC = true;
    var url = URL +"?v="+Math.random().toString();
    var result = null;
    $.ajax({
        type: "GET",
        url: url,
        dataType: "HTML",
        async: ASYNC,
        cache: false,
        success: function(data) {
            result = data;
        },
        complete: function() {}
    }).done(function() {
        if (ONDONE != null)
            ONDONE(result);
    });
    return result;
}

/**
 * Faz uma requisição para o servidor e retorna um html
 * @param {string} DIV Div ou tag em que será colocado o conteúdo HTML
 * @param {string} URL Caminho no servidor
 * @param {function} ONDONE Função a ser executada após o término da requisição
 * @param {boolean} ASYNC Determina se a excução vai ser síncrona ou assíncrona
 * @returns {string} string
 */
const ajaxLoadHTML = function(DIV, URL, ONDONE, ASYNC) {
    if (ASYNC === undefined) ASYNC = true;
    var url = URL +"?v="+Math.random().toString();
    var result = null
    return $.ajax({
        type: "GET",
        url: url,
        dataType: "HTML",
        async: ASYNC,
        cache: false,
        success: function(data) {
            result = data;
        },
        complete: function() {
            $(DIV).html(result);
        }
    }).done(function() {
        if (ONDONE != null)
            ONDONE(result);
        // $(DIV).html(result);
    });
}
$.fn.loadHTML = function(URL, ONDONE, ASYNC) {
    if (ASYNC === undefined) ASYNC = true;
    var url = URL +"?v="+Math.random().toString();
    var result = null;
    var _this = this;
    return $.ajax({
        type: "GET",
        url: url,
        dataType: "HTML",
        async: ASYNC,
        cache: false,
        success: function(data) {
            result = data;
        },
        complete: function() {}
    }).done(function() {
        _this.html(result);
        if (ONDONE != null) ONDONE();
    });
    //return result;
}

/**
 * Faz uma requisição para o servidor enviando dados ou não
 * @param {any[]} DATA Dados a serem enviados pro servidor
 * @param {string} COMMAND Comando no servidor
 * @param {function} ONDONE Função a ser executada após o término da requisição
 * @param {boolean} ASYNC Determina se a excução vai ser síncrona ou assíncrona
 * @returns {object} object
 */
const ajaxRequestJSON = function(DATA, COMMAND, ONDONE, ASYNC) {
    if (ASYNC === undefined) ASYNC = true;
    var url = String.format(API_URL, COMMAND);
    var result = null;
    $.ajax({
        type: "POST",
        url: url,
        dataType: "JSON",
        data: DATA,
        async: ASYNC,
        success: function(data) {
            result = data;
        },
        complete: function() {}
    }).done(function() {
        if (ONDONE != null)
            ONDONE(result);
    });
    return result;
}

/**
 * Faz uma requisição para o servidor enviando dados ou não
 * @param {any[]} DATA Dados a serem enviados pro servidor
 * @param {string} COMMAND Comando no servidor
 * @param {function} ONDONE Função a ser executada após o término da requisição
 * @param {boolean} ASYNC Determina se a excução vai ser síncrona ou assíncrona
 * @returns {object} object
 */
const ajaxRequestText = function(DATA, URL, ONDONE, ASYNC) {
    if (ASYNC === undefined) ASYNC = true;
    var url = URL;
    var result = null;
    $.ajax({
        type: "POST",
        url: url,
        dataType: "text",
        data: DATA,
        async: ASYNC,
        success: function(data) {
            result = data;
        },
        complete: function() {}
    }).done(function() {
        if (ONDONE != null)
            ONDONE(result);
    });
    return result;
}

/**
 * Obtém a URL completa atual
 * @returns {string} string
 */
function getUrl() {
    return window.location.href;
}

/**
 * Obtém o path da URL
 * @returns {string} string
 */
function getPath() {
    var path = window.location.href.split("/").slice(-1).pop().replace("#", "");
    return path.split("?")[0];
}

/**
 * Obtém a lista de parâmetros da URL e converte em um array
 * @returns {string[]} string[]
 */
function getUrlParameters() {
    var path = window.location.href.split("/").slice(-1).pop().replace("#", "");
    var parameters = path.substring(path.indexOf("?") + 1);
    return parameters.split("&");
}

/**
 * Converte os parametros da URL em um objeto
 * @returns {{}} object
 */
function parametersToObject() {
    var parameters = getUrlParameters();
    var i = 0;
    var obj = {};
    for (i = 0; i < parameters.length; i++) {
        var tmp = parameters[i].split("=");
        var key = decodeURIComponent(tmp[0]);
        if(key.includes("[]")){
            key = key.replace("[]","");
            if(Array.isArray(obj[key]))
                obj[key].push(tmp[1]);
            else
                obj[key] = [tmp[1]];
        }
        else
            obj[key] = decodeURIComponent(tmp[1]);
        // obj[tmp[0]] = decodeURIComponent(tmp[1]);
    }
    return obj;
}

function getRealPath() {
    return window.location.origin + window.location.pathname;
}

/**
 * Obtem o navegador do usuário
 * @returns {string|undefined} string | undefined
 */
const getBrowser = function() {
    const edge = 'Microsoft Edge';
    const ie10 = 'Internet Explorer 10';
    const ie11 = 'Internet Explorer 11';
    const opera = 'Opera';
    const firefox = 'Mozilla Firefox';
    const chrome = 'Google Chrome';
    const safari = 'Safari';
    var userAgent = navigator.userAgent.toLowerCase();

    if (/edge/i.test(userAgent)) {
        return edge;
    } else if (/rv:11/i.test(userAgent)) {
        return ie11;
    } else if (/msie 10/i.test(userAgent)) {
        return ie10;
    } else if (/opr/i.test(userAgent)) {
        return opera;
    } else if (/chrome/i.test(userAgent)) {
        return chrome;
    } else if (/firefox/i.test(userAgent)) {
        return firefox;
    } else if (!!navigator.userAgent.match(/Version\/[\d\.]+.*Safari/)) {
        return safari;
    }

    return undefined;
}

/**
 * Carrega um script dinâmicamente via Ajax
 * @param {string} url Caminho do script
 * @param {function} callback Função a ser executada após o carregamento do script
 * @param {boolean} async Indica se o script vai ser carregado de maneira assíncrona ou não. Default: true
 */
function loadScripts(url, callback, async) {
    if (async === undefined) async = true;
    jQuery.ajax({
        url: url,
        dataType: 'script',
        success: callback,
        complete: callback,
        async: async
    });
}

/**
 * Carrega um script criando uma tag script no corpo do HTML
 * @param {string} url Caminho do script
 * @param {string} type Tipo do script. Ex: text/javascript (default)
 * @param {function} callback Função a ser executada após o carregamento do script
 */
function importScript(url, type, callback) {
    if (type === undefined) type = "text/javascript";
    $('<script>', {
        type: type,
        src: url
    }).appendTo('head');
    if (callback !== undefined) callback();
}

/**
 * Carrega um arquivo CSS dinâmicamente
 * @param {string} url Caminho do arquivo
 */
function loadCSS(url) {
    $('<link>', {
        rel: 'stylesheet',
        type: 'text/css',
        href: url
    }).appendTo('head');
}

/**
 * Executa uma função de maneira assíncrona
 * @param {function} func Função a ser executada 
 * @param {function} callback Função a ser executada após o término da execução (opcional)
 */
function asyncInvoke(func, callback){
    return new Promise(func).then(callback).catch((err) => {
        console.log(err);
    });
}
/**
 * Carrega os scripts babel que estão no body do HTML, caso não tenha sido previamente carregado ou não tenha sido carregado corretamente
 * @returns {void} void
 */
const bodyBabel = function() {
    var body = document.querySelector('body');
    var scriptBlocks = body.querySelectorAll('script');
    Babel.transformScriptTags(scriptBlocks);
}
/**
 * 
 * @param {function} callback 
 */
function ready(callback){
    // in case the document is already rendered
    if (document.readyState!='loading') callback();
    // modern browsers
    else if (document.addEventListener) document.addEventListener('DOMContentLoaded', (e) =>{ callback(e); });
    // IE <= 8
    else document.attachEvent('onreadystatechange', (e) =>{
        if (document.readyState=='complete') callback(e);
    });
}

$(function() {
    Browser = getBrowser();
});