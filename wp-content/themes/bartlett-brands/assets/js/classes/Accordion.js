class AccordionClass {
  constructor () {
    if($('.accordion-active').length) {
      this.init()
    }
  }

  init () {
    $('.accordion-active').on('click', e => {
      e.preventDefault();

      const currentAccordion = $(e.target)
      const currentAccordionContent = currentAccordion.parent().find('.accordion-content')
      const heightCurrentAccordionContent = currentAccordionContent.find('div').outerHeight(true)
      const btnAccordion = currentAccordion.parent().find('.accordion-btn')
      if(currentAccordionContent.hasClass('open')) {
        currentAccordionContent.removeClass('open')
        currentAccordionContent.css('max-height', 0)
        btnAccordion.removeClass('open')
      }
      else {
        currentAccordionContent.addClass('open')
        currentAccordionContent.css('max-height', heightCurrentAccordionContent)
        btnAccordion.addClass('open')
      }
    });
  }
}

export default AccordionClass
