/*
* Add a carousel at the children of the HTMLElement Specified
* */
class Carousel{
    
    /*@private {HTMLDivElement}*/
    #root = this.#createDiv('caroussel');
    /*@private {HTMLDivElement}*/
    #container =  this.#createDiv('carousselContainer');
    /*@private {object}
    * @private {number} option.SlideToScroll
    * @private {number} option.SlideVisible
    */
    #option = {
        slidesToScroll : 1,
        slidesVisible : 1,
    };
    /*
    * @param {HTMLElement} element
    * @param{objet[]} option
    * @param{number} option.slidesToScroll
    * @param{number} option.slidesVisible
    *
    * Add a carousel at the children of the HTMLElement Specified
    * */
    constructor(element,option ={}){
        this.#option = Object.assign(this.#option,option);
        let children = [].slice.call(element.children)
        this.#root.appendChild(this.#container)
        element.appendChild(this.#root)
        children.forEach((child) => {
            let item = this.#createDiv('carousselItem')
            item.appendChild(child)
            this.#container.appendChild(item)
        });
    }

    /*
    * @param {string} classname
    * @param {string=""} txt
    * @return HTMLDivElement
    * */
    #createDiv(className,txt = ""){
        let div = document.createElement('div')
        div.setAttribute('class',className)
        div.appendChild(document.createTextNode(txt))
        return div;
    }
}