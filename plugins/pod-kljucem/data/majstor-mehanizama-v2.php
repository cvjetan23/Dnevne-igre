<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "majstor-mehanizama",
  "version": 2,
  "title": {
    "sr": "Majstor mehanizama",
    "en": "Master of Mechanisms"
  },
  "story": {
    "sr": "Svaka strana predmeta čuva deo odgovora.",
    "en": "Every face holds part of the answer."
  },
  "hint": {
    "sr": "Počni sa zadnjim dugmetom i bočnom pločom.",
    "en": "Start with the rear button and the side panel."
  },
  "artifact": {
    "sr": "Majstorski amblem",
    "en": "Master’s Emblem"
  },
  "difficulty": "hard",
  "material": "wood",
  "parts": [
    {
      "id": "screw",
      "type": "rotator",
      "appearance": "screw",
      "label": {
        "sr": "Mesingani šraf",
        "en": "Brass screw"
      },
      "position": [
        1.54,
        -0.5,
        -0.6
      ],
      "size": [
        0.4,
        0.4,
        0.15
      ],
      "max": 2,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "button": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "to-2-from-1",
          "from": 1,
          "to": 2,
          "requires": {
            "button": 1
          }
        },
        {
          "id": "to-1-from-2",
          "from": 2,
          "to": 1,
          "requires": {}
        }
      ]
    },
    {
      "id": "cord",
      "type": "removable",
      "appearance": "cord",
      "label": {
        "sr": "Vezica",
        "en": "Binding cord"
      },
      "position": [
        0,
        -0.48,
        1.2
      ],
      "size": [
        2.55,
        0.1,
        0.1
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {}
        }
      ]
    },
    {
      "id": "button",
      "type": "button",
      "label": {
        "sr": "Zadnje dugme",
        "en": "Rear button"
      },
      "position": [
        0,
        0.15,
        -1.14
      ],
      "size": [
        0.35,
        0.35,
        0.2
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "slide",
      "type": "slider",
      "label": {
        "sr": "Leva ploča",
        "en": "Left panel"
      },
      "position": [
        -1.52,
        0.1,
        0
      ],
      "size": [
        0.16,
        0.35,
        0.8
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "button": 1,
            "screw": 2
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "ring",
      "type": "rotator",
      "label": {
        "sr": "Prednji prsten",
        "en": "Front ring"
      },
      "position": [
        -0.55,
        0.1,
        1.14
      ],
      "size": [
        0.65,
        0.65,
        0.2
      ],
      "max": 4,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "slide": 1,
            "button": 0
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "to-2-from-1",
          "from": 1,
          "to": 2,
          "requires": {
            "slide": 1,
            "button": 0
          }
        },
        {
          "id": "to-1-from-2",
          "from": 2,
          "to": 1,
          "requires": {}
        },
        {
          "id": "to-3-from-2",
          "from": 2,
          "to": 3,
          "requires": {
            "slide": 1,
            "button": 0
          }
        },
        {
          "id": "to-2-from-3",
          "from": 3,
          "to": 2,
          "requires": {}
        },
        {
          "id": "to-4-from-3",
          "from": 3,
          "to": 4,
          "requires": {
            "slide": 1,
            "button": 0
          }
        },
        {
          "id": "to-3-from-4",
          "from": 4,
          "to": 3,
          "requires": {}
        }
      ]
    },
    {
      "id": "lock",
      "type": "lock",
      "label": {
        "sr": "Desna brava",
        "en": "Right lock"
      },
      "position": [
        1.52,
        0.1,
        0
      ],
      "size": [
        0.2,
        0.45,
        0.45
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "ring": 3
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "lever",
      "type": "lever",
      "label": {
        "sr": "Prednja poluga",
        "en": "Front lever"
      },
      "position": [
        0.65,
        0.1,
        1.14
      ],
      "size": [
        0.18,
        0.7,
        0.18
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "lock": 1,
            "ring": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "pin",
      "type": "removable",
      "label": {
        "sr": "Majstorski klin",
        "en": "Master pin"
      },
      "position": [
        0.8,
        0.5,
        -1.14
      ],
      "size": [
        0.18,
        0.5,
        0.18
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "lever": 1,
            "slide": 0,
            "cord": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "lid",
      "type": "hinge",
      "label": {
        "sr": "Poklopac",
        "en": "Lid"
      },
      "position": [
        0,
        0.9,
        0
      ],
      "size": [
        2.8,
        0.18,
        2.05
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "pin": 1,
            "button": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    }
  ],
  "win": {
    "lid": 1
  },
  "author": "Đorđe Cvjetan",
  "license": "Original procedural content; project license",
  "sources": [],
  "reviewed_on": "2026-12-04",
  "fiction": true,
  "practice": false,
  "inscription": {
    "sr": "Tri otvaraju bravu. Jedan oslobađa polugu. Klin čeka povratak ploče, poklopac — dugme.",
    "en": "Three release the lock. One frees the lever. The pin waits for the panel to return; the lid waits for the button."
  }
}
PUZZLE_JSON
, true);
