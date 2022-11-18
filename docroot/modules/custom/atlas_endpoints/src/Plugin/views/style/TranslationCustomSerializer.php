<?php

namespace Drupal\atlas_endpoints\Plugin\views\style;

use Drupal\Core\Cache\CacheableDependencyInterface;
use Drupal\rest\Plugin\views\style\Serializer;

/**
 * The style plugin for serialized output formats.
 *
 * Add and extra row to the output.
 *
 * @ingroup views_style_plugins
 *
 * @ViewsStyle(
 *   id = "translation_custom_serializer",
 *   title = @Translation("Translation Custom Serializer"),
 *   help = @Translation("Serializes views row data using the Serializer component."),
 *   display_types = {"data"}
 * )
 */
class TranslationCustomSerializer extends Serializer {

  public function render() {
    $rows = [];
    // If the Data Entity row plugin is used, this will be an array of entities
    // which will pass through Serializer to one of the registered Normalizers,
    // which will transform it to arrays/scalars. If the Data field row plugin
    // is used, $rows will not contain objects and will pass directly to the
    // Encoder.
    foreach ($this->view->result as $row_index => $row) {
        
        $name = $this->view->rowPlugin->render($row);
        //dump(get_class_methods($name['name']));
        
      $this->view->row_index = $row_index;
      $rows[$name['name']->__toString()] = $name['field_constant_value']->__toString();
    }
   // dump($rows); die;
    // $build = array(
    //     '#rows' => $rows,
    //   );
      unset($this->view->row_index);

       // Get the content type configured in the display or fallback to the
    // default.
    if (method_exists($this->displayHandler, 'getContentType')) {
        $content_type = $this->displayHandler->getContentType();
      }
      else {
        $content_type = !empty($this->options['formats']) ? reset($this->options['formats']) : 'json';
      }

      return $this->serializer->serialize($rows, $content_type, ['views_style_plugin' => $this]);
  }

}