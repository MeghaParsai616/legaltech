<?php

namespace Drupal\atlas_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * Provides a 'GTranslate language selector' block.
 *
 * @Block(
 *   id = "gtranslate_language_block",
 *   admin_label = @Translation("GTranslate Language Selector"),
 *   category = @Translation("Accessibility"),
 * )
 */
class GTranslateLanguageBlock extends BlockBase {

  const LANGUAGES = [
    'en' => 'English',
    'es' => 'Spanish',
  ];

  /**
   * Constructor.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->settings = \Drupal::config('gtranslate.settings');
  }

  /**
   * {@inheritDoc}
   */
  public function build() {
    $gtranslate_enterprise = $this->settings->get('gtranslate_enterprise');
    $gtranslate_pro = $this->settings->get('gtranslate_pro');
    $gtranslate_method = 'onfly';

    // Use redirect method if using Pro or Enterprise.
    if ($gtranslate_pro or $gtranslate_enterprise) {
      $gtranslate_method = 'redirect';
    }
    else {
      $gtranslate_method = 'onfly';
    }

    $block_content = $this->getBlockContent($gtranslate_method);

    $return = [
      '#theme' => 'gtranslate',
      '#gtranslate_html' => $block_content,
      // TODO:
      '#cache' => ['max-age' => 0],
    ];

    if (isset($jquery_slider)) {
      $return['#attached']['library'][] = 'gtranslate/jquery-slider';
    }

    return $return;
  }

  /**
   * Returns block content.
   *
   * @param $gtranslate_method
   *
   * @return string $block_content
   */
  protected function getBlockContent($gtranslate_method) {
    $gtranslate_main_lang = $this->settings->get('gtranslate_main_lang');
    // $current_language = isset($_SERVER['HTTP_X_GT_LANG']) ? $_SERVER['HTTP_X_GT_LANG'] : $gtranslate_main_lang;

    if ($gtranslate_method == 'redirect') {
      $block_content = $this->getBlockContentRedirect($gtranslate_method);
    }

    if ($gtranslate_method == 'onfly') {
      $block_content = $this->getBlockContentOnFly($gtranslate_method);
    }

    return $block_content;
  }

  /**
   * Onfly Translation block.
   *
   * @param $gtranslate_method
   *
   * @return string $block_content
   */
  protected function getBlockContentOnFly($gtranslate_method) {
    $gtranslate_main_lang = $this->settings->get('gtranslate_main_lang');
    $gtranslate_look = $this->settings->get('gtranslate_look');
    $block_content = $this->getGtranslateWidget($gtranslate_method);

    switch ($gtranslate_look) {
      case 'flags':
        $block_content .= '<ul>';
        foreach (self::LANGUAGES as $lang => $lang_name) {
          if ($this->settings->get('gtranslate_' . $lang)) {
            $block_content .= '<li><a href="javascript:doGTranslate(\'' . $gtranslate_main_lang . '|' . $lang . '\')" title="' . $lang_name . '" class="gt-language">' . $lang_name . '</a></li>';
          }
        }
        $block_content .= '</ul>';

        break;
    }
    return $block_content;
  }

  /**
   * Redirect translation block.
   *
   * @return string $block_content
   */
  protected function getBlockContentRedirect($gtranslate_method) {
    $gtranslate_new_window = $this->settings->get('gtranslate_new_window');
    $gtranslate_main_lang = $this->settings->get('gtranslate_main_lang');
    $gtranslate_look = $this->settings->get('gtranslate_look');
    $block_content = $this->getGtranslateWidget($gtranslate_method);

    if ($gtranslate_new_window) {
      $block_content .= $this->getNewWindowContent();
    }
    else {
      $block_content .= $this->getSameWindowContent();
    }

    switch ($gtranslate_look) {
      case 'flags':
        $block_content .= '<ul>';
        foreach (self::LANGUAGES as $lang => $lang_name) {
          if ($this->settings->get('gtranslate_' . $lang)) {
            $block_content .= '<li><a href="javascript:doGTranslate(\'' . $gtranslate_main_lang . '|' . $lang . '\')" title="' . $lang_name . '" class="gt-language">' . $lang_name . '</a></li>';
          }
        }
        $block_content .= '</ul>';
        break;
    }

    return $block_content;
  }

  /**
   * Returns New Window Content.
   *
   * @return string $block_content
   */
  protected function getNewWindowContent() {
    $block_content = '<script>';
    $gtranslate_main_lang = $this->settings->get('gtranslate_main_lang');
    $gtranslate_analytics = $this->settings->get('gtranslate_analytics');
    $gtranslate_pro = $this->settings->get('gtranslate_pro');
    $gtranslate_enterprise = $this->settings->get('gtranslate_enterprise');

    $block_content .= "function openTab(url) {var form=document.createElement('form');form.method='post';form.action=url;form.target='_blank';document.body.appendChild(form);form.submit();}";
    if ($gtranslate_pro) {
      if ($gtranslate_analytics) {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;var lang=lang_pair.split('|')[1];_gaq.push(['_trackEvent', 'GTranslate', lang, location.pathname+location.search]);var plang=location.pathname.split('/')[1];if(plang.length !=2 && plang != 'zh-CN' && plang != 'zh-TW')plang='" . $gtranslate_main_lang . "';if(lang == '" . $gtranslate_main_lang . "')openTab(location.protocol+'//'+location.host+location.pathname.replace('/'+plang+'/', '/')+location.search);else openTab(location.protocol+'//'+location.host+'/'+lang+location.pathname.replace('/'+plang+'/', '/')+location.search);}";
      }
      else {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;var lang=lang_pair.split('|')[1];var plang=location.pathname.split('/')[1];if(plang.length !=2 && plang != 'zh-CN' && plang != 'zh-TW')plang='" . $gtranslate_main_lang . "';if(lang == '" . $gtranslate_main_lang . "')openTab(location.protocol+'//'+location.host+location.pathname.replace('/'+plang+'/', '/')+location.search);else openTab(location.protocol+'//'+location.host+'/'+lang+location.pathname.replace('/'+plang+'/', '/')+location.search);}";
      }
    }
    elseif ($gtranslate_enterprise) {
      if ($gtranslate_analytics) {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;if(lang_pair=='')return;var lang=lang_pair.split('|')[1];if(typeof _gaq=='undefined')alert('Google Analytics is not installed, please turn off Analytics feature in GTranslate');else _gaq.push(['_trackEvent', 'doGTranslate', lang, location.hostname+location.pathname+location.search]);var plang=location.hostname.split('.')[0];if(plang.length !=2 && plang.toLowerCase() != 'zh-cn' && plang.toLowerCase() != 'zh-tw')plang='" . $gtranslate_main_lang . "';openTab(location.protocol+'//'+(lang == '" . $gtranslate_main_lang . "' ? '' : lang+'.')+location.hostname.replace('www.', '').replace(RegExp('^' + plang + '\\\\.'), '')+'" . \Drupal::request()->getRequestUri() . "');}";
      }
      else {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;if(lang_pair=='')return;var lang=lang_pair.split('|')[1];var plang=location.hostname.split('.')[0];if(plang.length !=2 && plang.toLowerCase() != 'zh-cn' && plang.toLowerCase() != 'zh-tw')plang='" . $gtranslate_main_lang . "';openTab(location.protocol+'//'+(lang == '" . $gtranslate_main_lang . "' ? '' : lang+'.')+location.hostname.replace('www.', '').replace(RegExp('^' + plang + '\\\\.'), '')+'" . \Drupal::request()->getRequestUri() . "');}";
      }
    }
    else {
      $block_content .= "if(top.location!=self.location)top.location=self.location;";
      $block_content .= "window['_tipoff']=function(){};window['_tipon']=function(a){};";
      if ($gtranslate_analytics) {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;if(lang_pair=='')return;if(location.hostname=='" . $_SERVER['HTTP_HOST'] . "' && lang_pair=='" . $gtranslate_main_lang . "|" . $gtranslate_main_lang . "')return;var lang=lang_pair.split('|')[1];_gaq.push(['_trackEvent', 'GTranslate', lang, location.pathname+location.search]);if(location.hostname!='" . $_SERVER['HTTP_HOST'] . "' && lang_pair=='" . $gtranslate_main_lang . "|<?php echo $mainlang; ?>')openTab(unescape(gfg('u')));else if(location.hostname=='" . $_SERVER['HTTP_HOST'] . "' && lang_pair!='" . $gtranslate_main_lang . "|" . $gtranslate_main_lang . "')openTab('http://translate.google.com/translate?client=tmpg&hl=en&langpair='+lang_pair+'&u='+escape(location.href));else openTab('http://translate.google.com/translate?client=tmpg&hl=en&langpair='+lang_pair+'&u='+unescape(gfg('u')));}";
      }
      else {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;if(location.hostname=='" . $_SERVER['HTTP_HOST'] . "' && lang_pair=='" . $gtranslate_main_lang . "|" . $gtranslate_main_lang . "')return;else if(location.hostname!='" . $_SERVER['HTTP_HOST'] . "' && lang_pair=='" . $gtranslate_main_lang . "|<?php echo $mainlang; ?>')openTab(unescape(gfg('u')));else if(location.hostname=='" . $_SERVER['HTTP_HOST'] . "' && lang_pair!='" . $gtranslate_main_lang . "|" . $gtranslate_main_lang . "')openTab('http://translate.google.com/translate?client=tmpg&hl=en&langpair='+lang_pair+'&u='+escape(location.href));else openTab('http://translate.google.com/translate?client=tmpg&hl=en&langpair='+lang_pair+'&u='+unescape(gfg('u')));}";
      }
      $block_content .= 'function gfg(name) {name=name.replace(/[\[]/,"\\\[").replace(/[\]]/,"\\\]");var regexS="[\\?&]"+name+"=([^&#]*)";var regex=new RegExp(regexS);var results=regex.exec(location.href);if(results==null)return "";return results[1];}';
    }

    $block_content .= '</script>';
    return $block_content;
  }

  /**
   * Returns block content.
   *
   * @return string $block_content
   */
  protected function getSameWindowContent() {
    $block_content = '<script>';
    $gtranslate_main_lang = $this->settings->get('gtranslate_main_lang');
    $gtranslate_analytics = $this->settings->get('gtranslate_analytics');
    $gtranslate_pro = $this->settings->get('gtranslate_pro');
    $gtranslate_enterprise = $this->settings->get('gtranslate_enterprise');

    if ($gtranslate_pro) {
      if ($gtranslate_analytics) {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;var lang=lang_pair.split('|')[1];_gaq.push(['_trackEvent', 'GTranslate', lang, location.pathname+location.search]);var plang=location.pathname.split('/')[1];if(plang.length !=2 && plang != 'zh-CN' && plang != 'zh-TW')plang='" . $gtranslate_main_lang . "';if(lang == '" . $gtranslate_main_lang . "')location.pathname=location.pathname.replace('/'+plang+'/', '/');else location.pathname='/'+lang+location.pathname.replace('/'+plang+'/', '/');}";
      }
      else {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;var lang=lang_pair.split('|')[1];var plang=location.pathname.split('/')[1];if(plang.length !=2 && plang != 'zh-CN' && plang != 'zh-TW')plang='" . $gtranslate_main_lang . "';if(lang == '" . $gtranslate_main_lang . "')location.pathname=location.pathname.replace('/'+plang+'/', '/');else location.pathname='/'+lang+location.pathname.replace('/'+plang+'/', '/');}";
      }
    }
    elseif ($gtranslate_enterprise) {
      if ($gtranslate_analytics) {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;if(lang_pair=='')return;var lang=lang_pair.split('|')[1];if(typeof _gaq=='undefined')alert('Google Analytics is not installed, please turn off Analytics feature in GTranslate');else _gaq.push(['_trackEvent', 'doGTranslate', lang, location.hostname+location.pathname+location.search]);var plang=location.hostname.split('.')[0];if(plang.length !=2 && plang.toLowerCase() != 'zh-cn' && plang.toLowerCase() != 'zh-tw')plang='" . $gtranslate_main_lang . "';location.href=location.protocol+'//'+(lang == '" . $gtranslate_main_lang . "' ? '' : lang+'.')+location.hostname.replace('www.', '').replace(RegExp('^' + plang + '\\\\.'), '')+'" . \Drupal::request()->getRequestUri() . "';}";
      }
      else {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;if(lang_pair=='')return;var lang=lang_pair.split('|')[1];var plang=location.hostname.split('.')[0];if(plang.length !=2 && plang.toLowerCase() != 'zh-cn' && plang.toLowerCase() != 'zh-tw')plang='" . $gtranslate_main_lang . "';location.href=location.protocol+'//'+(lang == '" . $gtranslate_main_lang . "' ? '' : lang+'.')+location.hostname.replace('www.', '').replace(RegExp('^' + plang + '\\\\.'), '')+'" . \Drupal::request()->getRequestUri() . "';}";
      }
    }
    else {
      $block_content .= "if(top.location!=self.location)top.location=self.location;";
      $block_content .= "window['_tipoff']=function(){};window['_tipon']=function(a){};";
      if ($gtranslate_analytics) {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;if(lang_pair=='')return;if(location.hostname=='" . $_SERVER['HTTP_HOST'] . "' && lang_pair=='" . $gtranslate_main_lang . "|" . $gtranslate_main_lang . "')return;var lang=lang_pair.split('|')[1];_gaq.push(['_trackEvent', 'GTranslate', lang, location.pathname+location.search]);if(location.hostname!='" . $_SERVER['HTTP_HOST'] . "' && lang_pair=='" . $gtranslate_main_lang . "|" . $gtranslate_main_lang . "')location.href=unescape(gfg('u'));else if(location.hostname=='" . $_SERVER['HTTP_HOST'] . "' && lang_pair!='" . $gtranslate_main_lang . "|" . $gtranslate_main_lang . "')location.href='http://translate.google.com/translate?client=tmpg&hl=en&langpair='+lang_pair+'&u='+escape(location.href);else location.href='http://translate.google.com/translate?client=tmpg&hl=en&langpair='+lang_pair+'&u='+unescape(gfg('u'));}";
      }
      else {
        $block_content .= "function doGTranslate(lang_pair) {if(lang_pair.value)lang_pair=lang_pair.value;if(location.hostname=='" . $_SERVER['HTTP_HOST'] . "' && lang_pair=='" . $gtranslate_main_lang . "|" . $gtranslate_main_lang . "')return;else if(location.hostname!='" . $_SERVER['HTTP_HOST'] . "' && lang_pair=='" . $gtranslate_main_lang . "|" . $gtranslate_main_lang . "')location.href=unescape(gfg('u'));else if(location.hostname=='" . $_SERVER['HTTP_HOST'] . "' && lang_pair!='" . $gtranslate_main_lang . "|" . $gtranslate_main_lang . "')location.href='http://translate.google.com/translate?client=tmpg&hl=en&langpair='+lang_pair+'&u='+escape(location.href);else location.href='http://translate.google.com/translate?client=tmpg&hl=en&langpair='+lang_pair+'&u='+unescape(gfg('u'));}";
      }
      $block_content .= 'function gfg(name) {name=name.replace(/[\[]/,"\\\[").replace(/[\]]/,"\\\]");var regexS="[\\?&]"+name+"=([^&#]*)";var regex=new RegExp(regexS);var results=regex.exec(location.href);if(results==null)return "";return results[1];}';
    }
    $block_content .= '</script>';
    return $block_content;
  }

  /**
   * GTranslate scripts.
   *
   * @param $gtranslate_method
   *
   * @return string $block_content
   */
  protected function getGtranslateWidget($gtranslate_method) {
    $block_content = '';
    $gtranslate_main_lang = $this->settings->get('gtranslate_main_lang');
    if ($gtranslate_method == 'onfly') {
      $block_content = <<<EOT
      <script>eval(unescape("eval%28function%28p%2Ca%2Cc%2Ck%2Ce%2Cr%29%7Be%3Dfunction%28c%29%7Breturn%28c%3Ca%3F%27%27%3Ae%28parseInt%28c/a%29%29%29+%28%28c%3Dc%25a%29%3E35%3FString.fromCharCode%28c+29%29%3Ac.toString%2836%29%29%7D%3Bif%28%21%27%27.replace%28/%5E/%2CString%29%29%7Bwhile%28c--%29r%5Be%28c%29%5D%3Dk%5Bc%5D%7C%7Ce%28c%29%3Bk%3D%5Bfunction%28e%29%7Breturn%20r%5Be%5D%7D%5D%3Be%3Dfunction%28%29%7Breturn%27%5C%5Cw+%27%7D%3Bc%3D1%7D%3Bwhile%28c--%29if%28k%5Bc%5D%29p%3Dp.replace%28new%20RegExp%28%27%5C%5Cb%27+e%28c%29+%27%5C%5Cb%27%2C%27g%27%29%2Ck%5Bc%5D%29%3Breturn%20p%7D%28%276%207%28a%2Cb%29%7Bn%7B4%282.9%29%7B3%20c%3D2.9%28%22o%22%29%3Bc.p%28b%2Cf%2Cf%29%3Ba.q%28c%29%7Dg%7B3%20c%3D2.r%28%29%3Ba.s%28%5C%27t%5C%27+b%2Cc%29%7D%7Du%28e%29%7B%7D%7D6%20h%28a%29%7B4%28a.8%29a%3Da.8%3B4%28a%3D%3D%5C%27%5C%27%29v%3B3%20b%3Da.w%28%5C%27%7C%5C%27%29%5B1%5D%3B3%20c%3B3%20d%3D2.x%28%5C%27y%5C%27%29%3Bz%283%20i%3D0%3Bi%3Cd.5%3Bi++%294%28d%5Bi%5D.A%3D%3D%5C%27B-C-D%5C%27%29c%3Dd%5Bi%5D%3B4%282.j%28%5C%27k%5C%27%29%3D%3DE%7C%7C2.j%28%5C%27k%5C%27%29.l.5%3D%3D0%7C%7Cc.5%3D%3D0%7C%7Cc.l.5%3D%3D0%29%7BF%286%28%29%7Bh%28a%29%7D%2CG%29%7Dg%7Bc.8%3Db%3B7%28c%2C%5C%27m%5C%27%29%3B7%28c%2C%5C%27m%5C%27%29%7D%7D%27%2C43%2C43%2C%27%7C%7Cdocument%7Cvar%7Cif%7Clength%7Cfunction%7CGTranslateFireEvent%7Cvalue%7CcreateEvent%7C%7C%7C%7C%7C%7Ctrue%7Celse%7CdoGTranslate%7C%7CgetElementById%7Cgoogle_translate_element2%7CinnerHTML%7Cchange%7Ctry%7CHTMLEvents%7CinitEvent%7CdispatchEvent%7CcreateEventObject%7CfireEvent%7Con%7Ccatch%7Creturn%7Csplit%7CgetElementsByTagName%7Cselect%7Cfor%7CclassName%7Cgoog%7Cte%7Ccombo%7Cnull%7CsetTimeout%7C500%27.split%28%27%7C%27%29%2C0%2C%7B%7D%29%29"))</script>
      EOT;
    }

    $default_language = $gtranslate_main_lang;
    if ($gtranslate_method == 'onfly') {
      $block_content .= <<<EOT
      <div id="google_translate_element2"></div>
      <script>function googleTranslateElementInit2() {new google.translate.TranslateElement({pageLanguage: '$default_language', autoDisplay: false}, 'google_translate_element2');}</script>
      <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit2"></script>
      EOT;
    }

    // Hide the Google Translate top bar.
    $block_content .= '<style>';
    $block_content .= "#goog-gt-tt {display:none !important;}
                       .goog-te-banner-frame {display:none !important;}
                       .goog-te-menu-value:hover {text-decoration:none !important;}
                       body {top:0 !important;}
                       #google_translate_element2 {display:none!important;}";
    $block_content .= '</style>';
    return $block_content;
  }

}
