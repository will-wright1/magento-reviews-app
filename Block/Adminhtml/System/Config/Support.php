<?php
declare(strict_types=1);

namespace ReviewAutomation\Reviews\Block\Adminhtml\System\Config;

use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;
use ReviewAutomation\Reviews\Model\SupportLinks;

class Support extends Field
{
    public function __construct(Context $context, private SupportLinks $links, array $data = [])
    {
        parent::__construct($context, $data);
    }

    protected function _getElementHtml(AbstractElement $element): string
    {
        return sprintf(
            '<p>%s</p><p>%s</p><p><a href="%s" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">%s</a>'
            . ' &middot; <a href="%s" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">%s</a>'
            . ' &middot; <a href="%s" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">%s</a></p>',
            $this->escapeHtml(__('Built by William James Wright. Registration is required for direct setup and compatibility support; downloads, installation and normal use remain available without registration.')),
            $this->escapeHtml(__('With Confirm Delete Actions 1.3.0 or later, register installed modules together at Stores > Configuration > William James Wright > Module Registration (Default Config). Otherwise use the website links below. You can register with your first support request or use your previously registered email.')),
            $this->escapeUrl($this->links->getRegistrationUrl()),
            $this->escapeHtml(__('Register this module')),
            $this->escapeUrl($this->links->getSupportUrl()),
            $this->escapeHtml(__('Request direct support')),
            $this->escapeUrl('https://github.com/will-wright1/magento-reviews-app/issues'),
            $this->escapeHtml(__('Report a public issue'))
        );
    }
}
