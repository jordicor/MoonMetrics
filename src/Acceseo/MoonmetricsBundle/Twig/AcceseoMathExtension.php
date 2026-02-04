<?php
namespace Acceseo\MoonmetricsBundle\Twig;

class AcceseoMathExtension extends \Twig_Extension
{
    public function getFunctions()
    {
        return array(
            'math_precision_*' =>  new \Twig_Function_Method($this, 'mathPrecision'),
        );
    }

    /**
     * Math operations with absolute precision.
     *
     * @param string $name
     * @param string $left
     * @param string $right
     *
     * @return string
     *
     * @throws \Twig_Error_Runtime
     */
    public function mathPrecision($name, $left , $right)
    {
        if (!function_exists('bc' . $name)) {
            throw new \Twig_Error_Runtime(sprintf('Unknown function call for "%s".', $name));
        }

        return call_user_func('bc' . $name, (string)$left , (string)$right, 2);
    }

    /**
     * {@inheritdoc}
     */
    public function getName()
    {
        return 'acceseo_math_extension';
    }
}