// Writers Marquee with drag/swipe support
export class WritersMarquee {
  constructor(selector = '.writers-marquee') {
    this.marquee = document.querySelector(selector);
    this.track = this.marquee?.querySelector('.writers-marquee-track');
    this.isPointerDown = false;
    this.hasDragged = false;
    this.suppressClick = false;
    this.dragThreshold = 6;
    this.startX = 0;
    this.scrollLeft = 0;
    this.animationPaused = false;
    this.rafId = null;

    if (this.marquee && this.track && this.marquee.dataset.marqueeInitialized !== 'true') {
      this.marquee.dataset.marqueeInitialized = 'true';
      this.boundOnDragStart = this.onDragStart.bind(this);
      this.boundOnDragMove = this.onDragMove.bind(this);
      this.boundOnDragEnd = this.onDragEnd.bind(this);
      this.boundResetPosition = this.resetPosition.bind(this);
      this.init();
    }
  }

  init() {
    this.bindEvents();
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      this.track.style.animation = 'none';
      this.startAutoScroll();
    }
  }

  bindEvents() {
    this.marquee.addEventListener('mousedown', this.boundOnDragStart);
    window.addEventListener('mousemove', this.boundOnDragMove);
    window.addEventListener('mouseup', this.boundOnDragEnd);
    window.addEventListener('mouseleave', this.boundOnDragEnd);

    this.marquee.addEventListener('touchstart', this.boundOnDragStart, { passive: true });
    window.addEventListener('touchmove', this.boundOnDragMove, { passive: false });
    window.addEventListener('touchend', this.boundOnDragEnd);

    // Prevent native link/image ghost-dragging from hijacking horizontal drag
    this.marquee.addEventListener('dragstart', (e) => e.preventDefault());

    // Suppress click navigation only when the user actually dragged past threshold
    this.marquee.addEventListener('click', (e) => {
      if (this.suppressClick) {
        e.preventDefault();
        e.stopPropagation();
        this.suppressClick = false;
      }
    }, true);

    this.marquee.addEventListener('mouseenter', () => this.pauseAutoScroll());
    this.marquee.addEventListener('mouseleave', () => this.resumeAutoScroll());

    this.marquee.addEventListener('focusin', () => this.pauseAutoScroll());
    this.marquee.addEventListener('focusout', () => this.resumeAutoScroll());

    window.addEventListener('resize', this.boundResetPosition);
  }

  destroy() {
    if (this.rafId) {
      cancelAnimationFrame(this.rafId);
      this.rafId = null;
    }
    window.removeEventListener('mousemove', this.boundOnDragMove);
    window.removeEventListener('mouseup', this.boundOnDragEnd);
    window.removeEventListener('mouseleave', this.boundOnDragEnd);
    window.removeEventListener('touchmove', this.boundOnDragMove);
    window.removeEventListener('touchend', this.boundOnDragEnd);
    window.removeEventListener('resize', this.boundResetPosition);
  }

  onDragStart(e) {
    if (e.type === 'mousedown' && e.button !== 0) return;

    this.isPointerDown = true;
    this.hasDragged = false;
    this.suppressClick = false;
    this.pauseAutoScroll();

    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
    this.startX = clientX;
    this.scrollLeft = this.getCurrentTranslateX();
    this.track.style.animation = 'none';
    this.track.style.transition = 'none';
  }

  onDragMove(e) {
    if (!this.isPointerDown) return;

    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
    const deltaX = clientX - this.startX;

    if (!this.hasDragged) {
      if (Math.abs(deltaX) <= this.dragThreshold) return;
      this.hasDragged = true;
      this.marquee.classList.add('dragging');
    }

    if (e.cancelable) {
      e.preventDefault();
    }

    const trackWidth = this.track.scrollWidth / 2;
    let newTranslateX = this.scrollLeft + deltaX;
    if (trackWidth > 0) {
      while (newTranslateX > 0) newTranslateX -= trackWidth;
      while (Math.abs(newTranslateX) >= trackWidth) newTranslateX += trackWidth;
    }

    this.setTranslateX(newTranslateX);
  }

  onDragEnd() {
    if (!this.isPointerDown) return;

    this.isPointerDown = false;
    this.marquee.classList.remove('dragging');
    this.resumeAutoScroll();

    if (this.hasDragged) {
      this.suppressClick = true;
      setTimeout(() => {
        this.suppressClick = false;
      }, 0);
    }
    this.hasDragged = false;
  }

  getCurrentTranslateX() {
    const style = window.getComputedStyle(this.track);
    const matrix = style.transform.match(/matrix\((.+)\)/);
    if (matrix) {
      return parseFloat(matrix[1].split(', ')[4]) || 0;
    }
    return 0;
  }

  setTranslateX(x) {
    this.track.style.transform = `translateX(${x}px)`;
  }

  startAutoScroll() {
    if (this.rafId) return;

    const animate = () => {
      if (!document.body.contains(this.marquee)) {
        this.destroy();
        return;
      }

      if (!this.animationPaused && !this.isPointerDown) {
        const currentX = this.getCurrentTranslateX();
        const trackWidth = this.track.scrollWidth / 2;
        const newX = currentX - 0.5;

        if (trackWidth > 0 && Math.abs(newX) >= trackWidth) {
          this.setTranslateX(newX + trackWidth);
        } else {
          this.setTranslateX(newX);
        }
      }
      this.rafId = requestAnimationFrame(animate);
    };

    animate();
  }

  pauseAutoScroll() {
    this.animationPaused = true;
  }

  resumeAutoScroll() {
    this.animationPaused = false;
  }

  resetPosition() {
    const trackWidth = this.track.scrollWidth / 2;
    const currentX = this.getCurrentTranslateX();
    if (trackWidth > 0 && Math.abs(currentX) >= trackWidth) {
      this.setTranslateX(currentX % trackWidth);
    }
  }
}

export function initWritersMarquee() {
  new WritersMarquee();
}