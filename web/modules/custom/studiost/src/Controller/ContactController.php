<?php

namespace Drupal\studiost\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Ajax\AjaxResponse;
//use Drupal\Core\Ajax\AlertCommand;
use Drupal\Core\Ajax\OpenOffCanvasDialogCommand;


class ContactController extends ControllerBase {

  public function showContactForm() {
    $response = new AjaxResponse();
    $title='Dialog Title'; /* The title of the dialog. */
    $content='Some Content'; /* The content that will be placed in the dialog, either a render array or an HTML string. */
    $dialog_options= ['minHeight'=>200,'resizable'=>true]; /* (optional) Array of options to be passed to the dialog implementation. Any jQuery UI option can be used. See http://api.jqueryui.com/dialog. */
    $settings=[]; /* (optional) Array of custom settings that will be passed to the Drupal behaviors on the content of the dialog. If left empty, the settings will be populated automatically from the current request. See https://www.drupal.org/docs/8/api/javascript-api/javascript-api-overview. */
    $position='{ my: "left top", at: "left bottom", of: button }'; /* (optional) String showing the position to render the off-canvas dialog. See https://api.jqueryui.com/position/ */
    $response->addCommand(new OpenOffCanvasDialogCommand($title,$content,$dialog_options,$settings,$position));
    
    // $response->addCommand(new AlertCommand('DOGS ARE GREAT!'));
    return $response;
   
  }

}