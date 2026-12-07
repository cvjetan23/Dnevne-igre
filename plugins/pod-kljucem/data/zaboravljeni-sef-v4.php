<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "zaboravljeni-sef",
  "version": 4,
  "title": {
    "sr": "Sef sa tri točka",
    "en": "The three-wheel safe"
  },
  "story": {
    "sr": "Tri poravnata točka oslobađaju ogradu. Ručica preko krute spojnice uvlači dva sigurnosna klina iz kućišta.",
    "en": "Three aligned wheels release the fence. The handle retracts two locking bolts through a rigid connecting rod."
  },
  "hint": {
    "sr": "Na poleđini su tri rimske oznake, poređane kao točkovi na vratima.",
    "en": "The back has three Roman marks in the same order as the door wheels."
  },
  "artifact": {
    "sr": "Mesingani ključ",
    "en": "Brass key"
  },
  "difficulty": "hard",
  "material": "brass",
  "parts": [
    {
      "id": "dial-a",
      "label": {
        "sr": "Levi točak",
        "en": "Left wheel"
      },
      "type": "rotator",
      "max": 5,
      "initial": 0,
      "position": [
        -0.8,
        0.18,
        1.28
      ],
      "size": [
        0.48,
        0.48,
        0.13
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
        },
        {
          "id": "2-to-3",
          "from": 2,
          "to": 3,
          "requires": {}
        },
        {
          "id": "3-to-2",
          "from": 3,
          "to": 2,
          "requires": {}
        },
        {
          "id": "3-to-4",
          "from": 3,
          "to": 4,
          "requires": {}
        },
        {
          "id": "4-to-3",
          "from": 4,
          "to": 3,
          "requires": {}
        },
        {
          "id": "4-to-5",
          "from": 4,
          "to": 5,
          "requires": {}
        },
        {
          "id": "5-to-4",
          "from": 5,
          "to": 4,
          "requires": {}
        }
      ],
      "appearance": "ring",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 5.235987755982989
        }
      }
    },
    {
      "id": "dial-b",
      "label": {
        "sr": "Srednji točak",
        "en": "Middle wheel"
      },
      "type": "rotator",
      "max": 5,
      "initial": 0,
      "position": [
        0,
        0.18,
        1.28
      ],
      "size": [
        0.48,
        0.48,
        0.13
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
        },
        {
          "id": "2-to-3",
          "from": 2,
          "to": 3,
          "requires": {}
        },
        {
          "id": "3-to-2",
          "from": 3,
          "to": 2,
          "requires": {}
        },
        {
          "id": "3-to-4",
          "from": 3,
          "to": 4,
          "requires": {}
        },
        {
          "id": "4-to-3",
          "from": 4,
          "to": 3,
          "requires": {}
        },
        {
          "id": "4-to-5",
          "from": 4,
          "to": 5,
          "requires": {}
        },
        {
          "id": "5-to-4",
          "from": 5,
          "to": 4,
          "requires": {}
        }
      ],
      "appearance": "ring",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 5.235987755982989
        }
      }
    },
    {
      "id": "dial-c",
      "label": {
        "sr": "Desni točak",
        "en": "Right wheel"
      },
      "type": "rotator",
      "max": 5,
      "initial": 0,
      "position": [
        0.8,
        0.18,
        1.28
      ],
      "size": [
        0.48,
        0.48,
        0.13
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
        },
        {
          "id": "2-to-3",
          "from": 2,
          "to": 3,
          "requires": {}
        },
        {
          "id": "3-to-2",
          "from": 3,
          "to": 2,
          "requires": {}
        },
        {
          "id": "3-to-4",
          "from": 3,
          "to": 4,
          "requires": {}
        },
        {
          "id": "4-to-3",
          "from": 4,
          "to": 3,
          "requires": {}
        },
        {
          "id": "4-to-5",
          "from": 4,
          "to": 5,
          "requires": {}
        },
        {
          "id": "5-to-4",
          "from": 5,
          "to": 4,
          "requires": {}
        }
      ],
      "appearance": "ring",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 5.235987755982989
        }
      }
    },
    {
      "id": "wheel",
      "label": {
        "sr": "Ručica ograde",
        "en": "Fence handle"
      },
      "type": "lever",
      "max": 1,
      "initial": 0,
      "position": [
        0.25,
        -0.34,
        1.3
      ],
      "size": [
        0.4,
        0.4,
        0.16
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "dial-a": 2,
            "dial-b": 3,
            "dial-c": 1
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
        "motion": {
          "mode": "rotate",
          "axis": "z",
          "travel": 3.141592653589793
        }
      }
    },
    {
      "id": "bolt",
      "label": {
        "sr": "Povezani sigurnosni klinovi",
        "en": "Linked locking bolts"
      },
      "type": "slider",
      "max": 1,
      "initial": 0,
      "position": [
        1.15,
        -0.34,
        1.17
      ],
      "size": [
        0.22,
        0.9,
        0.18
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
          "travel": -0.4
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
        -0.05,
        1.2
      ],
      "size": [
        2.65,
        1.34,
        0.18
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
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
            -1.35,
            0,
            0.02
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
    "shape": "vault",
    "finish": "steel",
    "treasure": "key",
    "marks": [
      "Ⅱ  ·  Ⅲ  ·  Ⅰ",
      "⌁"
    ],
    "assembly": "linked-v1"
  },
  "interlocks": [
    {
      "when": {
        "wheel": 0
      },
      "requires": {
        "bolt": 0
      }
    },
    {
      "when": {
        "wheel": 1
      },
      "requires": {
        "bolt": 1
      }
    },
    {
      "when": {
        "bolt": 1
      },
      "requires": {
        "dial-a": 2,
        "dial-b": 3,
        "dial-c": 1
      }
    },
    {
      "when": {
        "lid": 1
      },
      "requires": {
        "bolt": 1
      }
    }
  ],
  "channels": []
}
PUZZLE_JSON
,true);
