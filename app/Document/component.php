<?php

use Bindex\Document\CssStripper;
use Bindex\Document\Document;
use Bindex\Document\Html;
use Bindex\Document\JsonStripper;
use Bindex\Document\JsStripper;
use Bindex\Document\MdStripper;
use Bindex\Document\OgStripper;
use Bindex\Document\PdfStripper;
use Bindex\Document\TagStripper;
use Bindex\Document\XmlStripper;

$document = new Document();
$html = new Html();

$html->addStripper(new CssStripper());
$html->addStripper(new JsStripper());
$html->addStripper(new OgStripper());
$html->addStripper(new TagStripper());

$document->addStripper($html);

$document->addStripper(new JsonStripper());
$document->addStripper(new MdStripper());
$document->addStripper(new OgStripper());
$document->addStripper(new PdfStripper());
$document->addStripper(new XmlStripper());
