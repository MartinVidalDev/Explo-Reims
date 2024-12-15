/*
* Add a carousel at the children of the HTMLElement Specified
* */
class Carousel{
    
    /*@private {HTMLDivElement}*/
    #root = this.#createDiv('caroussel');
    /*@private {HTMLDivElement}*/
    #container =  this.#createDiv('carousselContainer');
    /*@private {array}*/
    #items = [HTMLDivElement];
    /*@private {number}*/
    #currentSlide = 0;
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
        this.#items = children.map((child) => {
            let item = this.#createDiv('carousselItem')
            item.appendChild(child)
            this.#container.appendChild(item)
            return item
        });
        this.#style()
        this.#createNav()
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

    /*
    * Refresh image size
    * */
    #style(){
        let ratio = this.#items.length / this.#option.slidesVisible;
        this.#container.style.width = (ratio * 100)+"%"
        this.#items.forEach((item)=> {
            item.style.width = ((100 / this.#option.slidesVisible) / ratio) + "%"
        });
    }

    /*
    * Create 2 buttons to move the carousel elements
    * */
    #createNav() {
        let nextButton = this.#createDiv('carousselNext', ">")
        let prevButton = this.#createDiv('carousselPrev', "<")
        this.#root.appendChild(nextButton);
        this.#root.appendChild(prevButton);
        nextButton.addEventListener('click', () => {
            this.#goToItem(this.#currentSlide + this.#option.slidesToScroll);
        })
        prevButton.addEventListener('click', () => {
            this.#goToItem(this.#currentSlide - this.#option.slidesToScroll);
        })
    }

    /*
    * @param {number} index
    * Move carousel images to index
    * */
    #goToItem(index){
        if (index < 0){
            index = this.#items.length - this.#option.slidesVisible;
        }else if (index >= this.#items.length || this.#items[this.#currentSlide + this.#option.slidesVisible] === undefined && index > this.#currentSlide){
            index = 0;
        }
        let translateX= index * -100/ this.#items.length
        this.#container.style.transform = 'translate3D('+ translateX +'%,0,0)';
        this.#currentSlide = index;
    }
}