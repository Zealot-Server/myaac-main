/* Optional page analytics. Account and parameterized pages never load this script. */
(function () {
  'use strict';
  var script = document.currentScript;
  var id = script && script.getAttribute('data-measurement-id');
  if (!/^G-[A-Z0-9]+$/.test(id || '')) return;
  var key = 'zealot.analytics-consent';
  var language = (document.documentElement.lang || 'en').slice(0, 2);
  var labels = {
    en: [
      'Help us understand visits with optional Google Analytics cookies.',
      'Allow',
      'Decline',
      'Privacy settings',
      'Privacy information',
    ],
    pt: [
      'Ajude-nos a entender as visitas usando cookies opcionais do Google Analytics.',
      'Aceitar',
      'Recusar',
      'Configurações de privacidade',
      'Informações de privacidade',
    ],
    es: [
      'Ayúdanos a entender las visitas mediante cookies opcionales de Google Analytics.',
      'Aceptar',
      'Rechazar',
      'Configuración de privacidad',
      'Información de privacidad',
    ],
  };
  var text = labels[language] || labels.en;
  var stored = null;
  try {
    stored = localStorage.getItem(key);
  } catch (e) {
    /* Do not load analytics without consent. */
  }
  var loaded = false;
  function start() {
    if (loaded) return;
    var canonical = document.querySelector('link[rel="canonical"]');
    var locationUrl = canonical && canonical.href;
    if (
      !locationUrl ||
      new URL(locationUrl).origin !== 'https://www.zealot.website' ||
      !/^(www\.)?zealot\.website$/.test(window.location.hostname)
    )
      return;
    loaded = true;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () {
      window.dataLayer.push(arguments);
    };
    window.gtag('js', new Date());
    window.gtag('config', id, {
      send_page_view: false,
      allow_google_signals: false,
      allow_ad_personalization_signals: false,
    });
    var referrer = '';
    try {
      if (document.referrer) referrer = new URL(document.referrer).origin + '/';
    } catch (e) {
      /* Ignore malformed referrers. */
    }
    window.gtag('event', 'page_view', {
      page_location: locationUrl,
      page_title: document.title,
      page_referrer: referrer,
    });
    var tag = document.createElement('script');
    tag.async = true;
    tag.referrerPolicy = 'origin';
    tag.src =
      'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
    document.head.appendChild(tag);
  }
  var panel = document.createElement('div');
  panel.setAttribute('role', 'region');
  panel.setAttribute('aria-label', text[3]);
  panel.style.cssText =
    'position:fixed;z-index:99999;bottom:12px;left:12px;max-width:380px;padding:12px;background:#28221c;color:white;border:1px solid #bda780;font:14px/1.4 Arial,sans-serif;box-shadow:0 2px 8px #0008';
  var explanation = document.createElement('span');
  explanation.textContent = text[0] + ' ';
  panel.appendChild(explanation);
  var info = document.createElement('a');
  info.href = '/privacy.html';
  info.textContent = text[4];
  info.style.color = '#f9d483';
  panel.appendChild(info);
  function choice(label, value) {
    var button = document.createElement('button');
    button.type = 'button';
    button.textContent = label;
    button.style.cssText = 'margin:8px 8px 0 0;padding:5px 12px;cursor:pointer';
    button.onclick = function () {
      try {
        localStorage.setItem(key, value);
      } catch (e) {
        if (value === 'yes') return;
      }
      if (value === 'yes') start();
      else if (loaded) {
        window.location.reload();
        return;
      }
      panel.hidden = true;
    };
    panel.appendChild(button);
  }
  choice(text[1], 'yes');
  choice(text[2], 'no');
  var settings = document.createElement('button');
  settings.type = 'button';
  settings.textContent = text[3];
  settings.style.cssText =
    'position:fixed;z-index:99998;bottom:4px;right:4px;font:11px Arial;background:#28221c;color:white;border:1px solid #bda780;cursor:pointer';
  settings.onclick = function () {
    panel.hidden = false;
  };
  panel.hidden = stored === 'yes' || stored === 'no';
  document.body.appendChild(panel);
  document.body.appendChild(settings);
  if (stored === 'yes') start();
})();
