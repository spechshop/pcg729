<?php


declare(strict_types=1);

namespace SPC\builder\extension;

use SPC\builder\Extension;
use SPC\builder\linux\library\libamd_embedded;
use SPC\util\CustomExt;

#[CustomExt('psampler')]
class psampler extends Extension
{
   public function getUnixConfigureArg($shared=false): string
   {

       $amd = $this->builder->getLib(libamd_embedded::NAME);
       $amdArg = $amd instanceof libamd_embedded
           ? ' --with-psampler-amd=' . escapeshellarg($amd->getPackagePath())
           : '';
       return '--enable-psampler '
           . '--with-extra-cflags=-I' . BUILD_ROOT_PATH . '/include '
           . '--with-extra-ldflags=-L' . BUILD_ROOT_PATH . '/lib' . $amdArg;
   }

}
