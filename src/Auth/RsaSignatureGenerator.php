<?php
namespace ClaudioRotu\Module\Auth;

interface SignatureGeneratorInterface
{
    public function generate(array $claims): string;
}