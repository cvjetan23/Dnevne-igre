<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "skriveni-mehanizam",
  "version": 4,
  "title": {
    "sr": "Arhivarova komoda",
    "en": "The archivist’s cabinet"
  },
  "story": {
    "sr": "Prednja maska fioke skriva točak zatezne sajle. Sajla preko kotura drži zasun donjih vrata. Najpre oslobodi fioku.",
    "en": "The drawer apron conceals a cable wheel. Its cable runs around a pulley to retain the lower door bolt. Release the drawer first."
  },
  "hint": {
    "sr": "Posle oslobađanja fioke pogledaj prostor iza njene donje maske. Prati sajlu do zasuna vrata.",
    "en": "After releasing the drawer, inspect behind its lower apron. Follow the cable to the door bolt."
  },
  "artifact": {
    "sr": "Poruka na svitku",
    "en": "A message on a scroll"
  },
  "difficulty": "easy",
  "material": "wood",
  "parts": [
    {
      "id": "cord",
      "label": {
        "sr": "Transportna vezica",
        "en": "Transit cord"
      },
      "type": "removable",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        0.48,
        1.26
      ],
      "size": [
        2.45,
        0.09,
        0.09
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        }
      ],
      "appearance": "cord",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "y",
          "travel": 0
        }
      }
    },
    {
      "id": "screw",
      "label": {
        "sr": "Šraf zadnje vođice",
        "en": "Rear runner screw"
      },
      "type": "rotator",
      "max": 2,
      "initial": 0,
      "position": [
        0,
        0.48,
        -1.16
      ],
      "size": [
        0.36,
        0.36,
        0.15
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "1-to-2",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "2-to-1",
          "from": 2,
          "to": 1,
          "requires": {}
        }
      ],
      "appearance": "screw",
      "visual": {
        "face": "back",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": -6.28
        }
      }
    },
    {
      "id": "drawer",
      "label": {
        "sr": "Gornja fioka",
        "en": "Upper drawer"
      },
      "type": "slider",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        0.48,
        1.14
      ],
      "size": [
        2.4,
        0.36,
        0.16
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "cord": 1,
            "screw": 2
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "drawer",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.75
        }
      }
    },
    {
      "id": "release",
      "label": {
        "sr": "Točak ispod fioke",
        "en": "Wheel below the drawer"
      },
      "type": "lever",
      "max": 1,
      "initial": 0,
      "position": [
        0.9,
        0.14,
        1.1
      ],
      "size": [
        0.36,
        0.36,
        0.12
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "drawer": 1
          },
          "effects": {
            "bolt": 1
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {
            "drawer": 1
          },
          "effects": {
            "bolt": 0
          }
        }
      ],
      "appearance": "wheel",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": -1.5707963267948966
        }
      }
    },
    {
      "id": "bolt",
      "label": {
        "sr": "Zasun vrata",
        "en": "Door bolt"
      },
      "type": "slider",
      "max": 1,
      "initial": 0,
      "position": [
        1.3,
        -0.09,
        1.19
      ],
      "size": [
        0.48,
        0.13,
        0.16
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "bolt",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "x",
          "travel": 0.24
        }
      }
    },
    {
      "id": "lid",
      "label": {
        "sr": "Vrata komore",
        "en": "Chamber door"
      },
      "type": "hinge",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        -0.37,
        1.16
      ],
      "size": [
        2.52,
        0.72,
        0.18
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "release": 1,
            "bolt": 1
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "door",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "rotate",
          "axis": "y",
          "travel": -1.5,
          "pivot": [
            -1.3,
            0,
            0.06
          ]
        }
      }
    }
  ],
  "win": {
    "lid": 1
  },
  "author": "Đorđe Cvjetan",
  "license": "Original procedural content; project license",
  "sources": [
    "Original procedural design; principles researched, no third-party model or drawing copied."
  ],
  "reviewed_on": "2026-12-07",
  "fiction": true,
  "practice": false,
  "inscription": {
    "sr": "Prati vođice, oslonce i mesta na kojima se delovi dodiruju.",
    "en": "Follow the guides, supports and points where the parts meet."
  },
  "construction": {
    "shape": "cabinet",
    "finish": "oak",
    "treasure": "scroll",
    "marks": [
      "↔  ⌁",
      "Ⅰ  Ⅱ"
    ],
    "assembly": "linked-v1"
  },
  "interlocks": [
    {
      "when": {
        "release": 0
      },
      "requires": {
        "bolt": 0
      }
    },
    {
      "when": {
        "release": 1
      },
      "requires": {
        "bolt": 1
      }
    },
    {
      "when": {
        "lid": 1
      },
      "requires": {
        "release": 1,
        "bolt": 1
      }
    },
    {
      "when": {
        "drawer": 0
      },
      "requires": {
        "release": 0
      }
    }
  ],
  "channels": []
}
PUZZLE_JSON
,true);
