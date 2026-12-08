// popup-exit.js v3.0
// UVA - Semana Última Chance 2026.
// Controlador único para preview, exit intent, fechamento e cópia de cupom.
(function(){'use strict';
function initPopup(){
var popup=document.getElementById('exit-popup');if(!popup)return;
var config=window.PopupConfig||{},isPreview=config.modoPreview===true,expirationMinutes=parseInt(config.intervaloMinutos,10)||10,couponCode=String(config.couponCode||'ULTIMACHANCE5S'),storageKey=String(config.storageKey||'uva_exit_popup_semana_ultima_chance_2026_v1');
var dialog=popup.querySelector('.uvapop__dialog'),closeButton=popup.querySelector('.uvapop__close'),couponButton=popup.querySelector('.uvapop__coupon');
var hasShownThisPage=false,previousHtmlOverflow='',previousBodyOverflow='',previouslyFocusedElement=null;
function readLastShown(){try{var value=localStorage.getItem(storageKey);return value?parseInt(value,10):0}catch(e){return 0}}
function canShowPopup(){var lastShown=readLastShown();return !lastShown||((Date.now()-lastShown)/60000>=expirationMinutes)}
function markPopupAsShown(){try{localStorage.setItem(storageKey,String(Date.now()))}catch(e){}}
function lockScroll(){previousHtmlOverflow=document.documentElement.style.overflow;previousBodyOverflow=document.body.style.overflow;document.documentElement.style.overflow='hidden';document.body.style.overflow='hidden'}
function unlockScroll(){document.documentElement.style.overflow=previousHtmlOverflow;document.body.style.overflow=previousBodyOverflow}
function showPopup(force){force=force===true;if(!isPreview&&!force){if(hasShownThisPage||!canShowPopup())return;hasShownThisPage=true;markPopupAsShown();document.removeEventListener('mouseout',exitIntentHandler)}
previouslyFocusedElement=document.activeElement;popup.classList.add('is-visible');popup.setAttribute('aria-hidden','false');lockScroll();if(dialog){setTimeout(function(){try{dialog.focus({preventScroll:true})}catch(e){dialog.focus()}},50)}}
function closePopup(){if(!popup.classList.contains('is-visible'))return;popup.classList.remove('is-visible');popup.setAttribute('aria-hidden','true');unlockScroll();if(previouslyFocusedElement&&typeof previouslyFocusedElement.focus==='function'){try{previouslyFocusedElement.focus({preventScroll:true})}catch(e){previouslyFocusedElement.focus()}}}
function exitIntentHandler(event){var leavingTop=event.clientY<=0||(!event.relatedTarget&&event.clientY<10);if(leavingTop)showPopup(isPreview)}
async function copyCoupon(){var copied=false;try{if(navigator.clipboard&&window.isSecureContext){await navigator.clipboard.writeText(couponCode);copied=true}}catch(e){copied=false}
if(!copied){try{var t=document.createElement('textarea');t.value=couponCode;t.setAttribute('readonly','');t.style.position='fixed';t.style.left='-9999px';t.style.top='0';t.style.width='1px';t.style.height='1px';t.style.opacity='0';document.body.appendChild(t);t.focus();t.select();t.setSelectionRange(0,t.value.length);copied=document.execCommand('copy');t.remove()}catch(e){copied=false}}
if(couponButton){couponButton.classList.add('is-copied');setTimeout(function(){couponButton.classList.remove('is-copied')},1800)}
if(!copied&&window.console&&console.warn)console.warn('Não foi possível copiar automaticamente o cupom.');return copied}
function createPreviewBar(){if(!isPreview)return;var bar=document.createElement('div');bar.style.cssText='position:fixed;top:0;left:0;right:0;z-index:2147483647;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:9px 16px;background:#b45309;color:#fff;font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:1.4;box-shadow:0 2px 8px rgba(0,0,0,.3)';bar.innerHTML='<span>👁 <strong>Pré-visualização</strong> — mova o mouse para fora da janela pelo topo ou use o botão.</span><button type="button" class="popup-preview-open" style="flex-shrink:0;background:#fff;color:#b45309;border:0;padding:6px 16px;border-radius:4px;font-size:13px;font-weight:700;cursor:pointer">Abrir popup</button>';document.body.appendChild(bar);var b=bar.querySelector('.popup-preview-open');if(b)b.addEventListener('click',function(){showPopup(true)})}
document.addEventListener('mouseout',exitIntentHandler);if(closeButton)closeButton.addEventListener('click',closePopup);popup.addEventListener('click',function(e){if(e.target===popup)closePopup()});document.addEventListener('keydown',function(e){if(e.key==='Escape'&&popup.classList.contains('is-visible'))closePopup()});if(couponButton)couponButton.addEventListener('click',function(e){e.preventDefault();e.stopPropagation();copyCoupon()});createPreviewBar();
window.UVAPopup={open:function(){showPopup(true)},close:closePopup,reset:function(){try{localStorage.removeItem(storageKey)}catch(e){}hasShownThisPage=false;closePopup();document.removeEventListener('mouseout',exitIntentHandler);document.addEventListener('mouseout',exitIntentHandler)},hasSeenRecently:function(){return !canShowPopup()},copyCoupon:copyCoupon};
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',initPopup,{once:true});else initPopup();
})();