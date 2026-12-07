<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "skriveni-mehanizam",
  "version": 3,
  "title": {
    "sr": "Arhivarova komoda",
    "en": "The archivist’s cabinet"
  },
  "story": {
    "sr": "Gornja fioka krije polugu koja povlači zasun donjih vrata. Transportna vezica i zadnji šraf štite vođice.",
    "en": "The upper drawer conceals a lever connected to the lower door bolt. A transit cord and rear screw protect the runners."
  },
  "hint": {
    "sr": "Najpre oslobodi fioku. Posmatraj polugu i štap koji vode ka donjim vratima.",
    "en": "Release the drawer first. Follow its lever and the rod leading to the lower door."
  },
  "artifact": {
    "sr": "Kameni kompas",
    "en": "Stone Compass"
  },
  "difficulty": "easy",
  "material": "stone",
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
        0.34,
        1.25
      ],
      "size": [
        2.45,
        0.1,
        0.1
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
        "mark": "",
        "motion": {
          "mode": "translate",
          "axis": "y",
          "travel": -0.3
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
        0.35,
        -1.14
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
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": -3.2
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
        0.38,
        1.12
      ],
      "size": [
        2.4,
        0.46,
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
        "mark": "",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.85
        }
      }
    },
    {
      "id": "release",
      "label": {
        "sr": "Poluga u fioci",
        "en": "Drawer release lever"
      },
      "type": "lever",
      "max": 1,
      "initial": 0,
      "position": [
        0.1,
        0.42,
        1.85
      ],
      "size": [
        0.35,
        0.35,
        0.14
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
          "requires": {},
          "effects": {
            "bolt": 0
          }
        }
      ],
      "appearance": "wheel",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 1.5
        }
      },
      "reveal": {
        "drawer": 1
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
        0.8,
        -0.4,
        1.22
      ],
      "size": [
        0.5,
        0.14,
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
        "mark": "",
        "motion": {
          "mode": "translate",
          "axis": "x",
          "travel": -0.3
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
        -0.18,
        1.15
      ],
      "size": [
        2.55,
        1.15,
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
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "y",
          "travel": -1.5,
          "pivot": [
            -1.27,
            0,
            0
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
    "sr": "Gravure i useci pripadaju istom mehanizmu.",
    "en": "The engravings and notches belong to the same mechanism."
  },
  "construction": {
    "shape": "cabinet",
    "finish": "oak",
    "treasure": "scroll",
    "marks": [
      "↔  ⌁",
      "Ⅰ  Ⅱ"
    ]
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
